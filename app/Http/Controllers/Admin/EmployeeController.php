<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function __construct(private ActivityLogger $activityLogger) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $employees = Employee::query()
            ->with('user.role')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.employees.list.index', compact('employees', 'search'));
    }

    public function create(Request $request): View
    {
        $actor = $this->authenticatedUser($request);
        $roles = $this->assignableRoles($actor);
        $unassignedUsers = $this->linkableUsers($actor);

        return view('admin.employees.create.index', compact('roles', 'unassignedUsers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $actor = $this->authenticatedUser($request);
        $existingUserIds = $this->linkableUsers($actor)->modelKeys();
        $assignableRoleIds = $this->assignableRoles($actor)->modelKeys();
        $usingExistingAccount = $request->filled('existing_user_id');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'existing_user_id' => ['nullable', 'integer', Rule::in($existingUserIds)],
            'email' => [
                $usingExistingAccount ? 'nullable' : 'required',
                'email',
                'max:255',
                ...($usingExistingAccount ? [] : [Rule::unique('users', 'email')]),
            ],
            'phone' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', 'max:50'],
            'role_id' => ['required', 'integer', Rule::in($assignableRoleIds)],
            'password' => [
                $usingExistingAccount ? 'nullable' : 'required',
                'confirmed',
                Password::default(),
            ],
        ]);

        $employee = DB::transaction(function () use ($actor, $data, $request, $usingExistingAccount): Employee {
            $role = Role::findOrFail($data['role_id']);

            if ($usingExistingAccount) {
                $user = User::query()
                    ->whereDoesntHave('employee')
                    ->lockForUpdate()
                    ->findOrFail($data['existing_user_id']);

                $user->loadMissing('role');

                if (! $actor->role?->is_system && (
                    $user->role?->is_system
                    || array_diff($user->role?->permissions ?? [], $actor->role?->permissions ?? []) !== []
                )) {
                    throw ValidationException::withMessages([
                        'existing_user_id' => 'Não pode associar uma conta com permissões superiores às do seu perfil.',
                    ]);
                }

                if ($user->role?->is_system && $role->id !== $user->role_id
                    && User::query()->where('role_id', $user->role_id)->where('is_active', true)->count() <= 1) {
                    throw ValidationException::withMessages([
                        'role_id' => 'O último administrador ativo não pode perder o acesso administrativo.',
                    ]);
                }

                $user->name = $data['name'];
                $user->role()->associate($role);
                $user->save();
            } else {
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                ]);
                $user->role()->associate($role);
                $user->save();
            }

            $employee = Employee::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'phone' => $data['phone'],
                'adress' => $data['address'],
                'gender' => $data['gender'],
                'email' => $user->email,
            ]);
            $employee->code = 'FUNC-'.str_pad((string) $employee->id, 5, '0', STR_PAD_LEFT);
            $employee->save();

            $this->activityLogger->record(
                $request->user(),
                'employees.created',
                "Funcionário {$employee->name} ({$employee->code}) criado.",
                $employee,
                ['role_id' => $user->role_id],
            );

            return $employee;
        });

        return redirect()->route('employees.index')
            ->with('success', "Funcionário {$employee->code} criado com sucesso.");
    }

    public function edit(Request $request, Employee $employee): View
    {
        $actor = $this->authenticatedUser($request);
        $employee->load('user.role');
        abort_unless($employee->user, 409, 'Este funcionário ainda não tem uma conta de acesso associada.');

        $roles = $this->assignableRoles($actor, $employee->user->role_id);

        return view('admin.employees.edit.index', compact('employee', 'roles'));
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $actor = $this->authenticatedUser($request);
        $employee->load('user.role');
        abort_unless($employee->user, 409, 'Este funcionário ainda não tem uma conta de acesso associada.');

        $user = $employee->user;
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', 'max:50'],
            'role_id' => ['required', 'integer', Rule::in($this->assignableRoles($actor, $user->role_id)->modelKeys())],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'confirmed', Password::default()],
        ]);

        $isActive = (bool) $data['is_active'];
        $role = Role::findOrFail($data['role_id']);

        if ($user->is($request->user()) && ! $isActive) {
            return back()->withErrors([
                'is_active' => 'Não pode desativar a sua própria conta.',
            ])->withInput();
        }

        if ($user->role?->is_system && ($role->id !== $user->role_id || ! $isActive)) {
            $activeAdministrators = User::query()
                ->where('role_id', $user->role_id)
                ->where('is_active', true)
                ->count();

            if ($activeAdministrators <= 1) {
                return back()->withErrors([
                    'role_id' => 'O último administrador ativo não pode perder o acesso administrativo.',
                ])->withInput();
            }
        }

        DB::transaction(function () use ($data, $employee, $isActive, $request, $role, $user): void {
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->is_active = $isActive;

            if ($data['password'] ?? false) {
                $user->password = $data['password'];
            }

            $user->role()->associate($role);
            $user->save();

            $employee->update([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'adress' => $data['address'],
                'gender' => $data['gender'],
            ]);

            $this->activityLogger->record(
                $request->user(),
                'employees.updated',
                "Funcionário {$employee->name} ({$employee->code}) atualizado.",
                $employee,
                ['role_id' => $role->id, 'is_active' => $isActive],
            );
        });

        return redirect()->route('employees.index')->with('success', 'Funcionário atualizado com sucesso.');
    }

    public function destroy(Request $request, Employee $employee): RedirectResponse
    {
        $actor = $this->authenticatedUser($request);
        $employee->load('user.role');
        abort_unless($employee->user, 409, 'Este funcionário ainda não tem uma conta de acesso associada.');

        $user = $employee->user;

        if ($user->role?->is_system && ! $actor->role?->is_system) {
            return back()->with('error', 'A conta de administrador do sistema não pode ser desativada por este perfil.');
        }

        if ($user->is($request->user())) {
            return back()->with('error', 'Não pode desativar a sua própria conta.');
        }

        if ($user->role?->is_system && User::query()
            ->where('role_id', $user->role_id)
            ->where('is_active', true)
            ->count() <= 1) {
            return back()->with('error', 'O último administrador ativo não pode ser desativado.');
        }

        DB::transaction(function () use ($employee, $request, $user): void {
            $user->is_active = false;
            $user->save();

            $this->activityLogger->record(
                $request->user(),
                'employees.deactivated',
                "Funcionário {$employee->name} ({$employee->code}) desativado.",
                $employee,
            );
        });

        return redirect()->route('employees.index')->with('success', 'Funcionário desativado com sucesso.');
    }

    /**
     * @return Collection<int, Role>
     */
    private function assignableRoles(User $actor, ?int $existingRoleId = null): Collection
    {
        $actor->loadMissing('role');
        $actorPermissions = $actor->role?->permissions ?? [];

        return Role::query()->orderBy('name')->get()
            ->filter(static function (Role $role) use ($actor, $actorPermissions, $existingRoleId): bool {
                if ($actor->role?->is_system) {
                    return true;
                }

                return ! $role->is_system
                    && ($role->id === $existingRoleId
                        || array_diff($role->permissions ?? [], $actorPermissions) === []);
            })
            ->values();
    }

    /**
     * @return Collection<int, User>
     */
    private function linkableUsers(User $actor): Collection
    {
        $actor->loadMissing('role');
        $actorPermissions = $actor->role?->permissions ?? [];
        $users = User::query()
            ->with('role')
            ->whereDoesntHave('employee')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role_id']);

        if ($actor->role?->is_system) {
            return $users;
        }

        return $users->filter(static function (User $user) use ($actorPermissions): bool {
            return ! $user->role?->is_system
                && array_diff($user->role?->permissions ?? [], $actorPermissions) === [];
        })->values();
    }

    private function authenticatedUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->is_active, 403);

        return $user;
    }
}
