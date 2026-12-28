<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Role;
use App\Models\Sale;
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

    /**
     * Lista funcionários, contas, perfis e códigos.
     *
     * A pesquisa é opcional e procura nos campos normalmente usados para
     * localizar um registo; as relações são carregadas em conjunto para evitar
     * consultas adicionais por cada linha da tabela.
     */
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

    /**
     * Prepara os perfis e as contas existentes que o utilizador pode associar.
     *
     * A lista de perfis e de contas é filtrada pelos limites de autorização do
     * ator para que a interface não ofereça opções que o servidor recusaria.
     */
    public function create(Request $request): View
    {
        $actor = $this->authenticatedUser($request);
        $roles = $this->assignableRoles($actor);
        $unassignedUsers = $this->linkableUsers($actor);

        return view('admin.employees.create.index', compact('roles', 'unassignedUsers'));
    }

    /**
     * Cria uma conta nova ou associa uma conta sem funcionário a um novo registo.
     *
     * Email e password só são obrigatórios no fluxo de conta nova. A transação
     * mantém conta, funcionário, código e auditoria consistentes se alguma etapa
     * falhar.
     */
    public function store(Request $request): RedirectResponse
    {
        $actor = $this->authenticatedUser($request);
        // Os IDs válidos vêm das opções filtradas para o perfil que está a criar.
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
                // O bloqueio evita que duas requisições associem simultaneamente a mesma conta.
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
                // A password é convertida em hash pelo cast do modelo User.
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
                // O nome "adress" preserva a coluna existente no schema do projeto.
                'adress' => $data['address'],
                'gender' => $data['gender'],
                'email' => $user->email,
            ]);
            // O ID gerado pelo banco garante um código distinto sem depender de entrada do navegador.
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

    /** Carrega os dados relacionados e os perfis que este ator pode atribuir. */
    public function edit(Request $request, Employee $employee): View
    {
        $actor = $this->authenticatedUser($request);
        $employee->load('user.role');
        abort_unless($employee->user, 409, 'Este funcionário ainda não tem uma conta de acesso associada.');

        $roles = $this->assignableRoles($actor, $employee->user->role_id);

        return view('admin.employees.edit.index', compact('employee', 'roles'));
    }

    /**
     * Atualiza, numa transação, os dados pessoais, o perfil e o estado da conta.
     *
     * Não permite desativar a própria conta nem remover o último administrador
     * ativo; a alteração da password é opcional.
     */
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
            // Confirma que continuará a existir pelo menos um administrador ativo.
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

            // Sincroniza o perfil público do funcionário com os dados da conta.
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

    /**
     * Apaga o funcionário e a respetiva conta, mantendo as referências históricas das vendas.
     */
    public function destroy(Request $request, Employee $employee): RedirectResponse
    {
        $actor = $this->authenticatedUser($request);
        $employee->load('user.role');
        $user = $employee->user;

        if ($user) {
            if ($user->role?->is_system && ! $actor->role?->is_system) {
                return back()->with('error', 'A conta de administrador do sistema não pode ser apagada por este perfil.');
            }

            if ($user->is($actor)) {
                return back()->with('error', 'Não pode apagar a sua própria conta.');
            }

            if ($user->role?->is_system && $user->is_active && User::query()
                ->where('role_id', $user->role_id)
                ->where('is_active', true)
                ->count() <= 1) {
                return back()->with('error', 'O último administrador ativo não pode ser apagado.');
            }
        }

        DB::transaction(function () use ($employee, $request, $user): void {
            Sale::query()
                ->where('employee_id', $employee->id)
                ->whereNull('employee_code')
                ->update(['employee_code' => $employee->code]);

            $this->activityLogger->record(
                $request->user(),
                'employees.deleted',
                "Funcionário {$employee->name} ({$employee->code}) apagado permanentemente.",
                $employee,
                ['employee_code' => $employee->code],
            );

            if ($user) {
                if (config('session.driver') === 'database') {
                    DB::table(config('session.table', 'sessions'))
                        ->where('user_id', $user->id)
                        ->delete();
                }

                $user->delete();
            }

            $employee->delete();
        });

        return redirect()->route('employees.index')->with('success', 'Funcionário apagado permanentemente.');
    }

    /**
     * Devolve perfis que o ator pode atribuir.
     *
     * Um administrador de sistema pode escolher qualquer perfil. Outros atores
     * só podem atribuir perfis cujas permissões sejam subconjunto das próprias;
     * ao editar, o perfil atual também é mantido disponível para não forçar uma
     * alteração de acesso.
     *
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
     * Devolve contas sem funcionário que podem ser associadas por este ator.
     *
     * Contas de sistema e contas com permissões superiores não são expostas a
     * gestores comuns, evitando que a associação se transforme numa elevação
     * de privilégios.
     *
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

    /** Exige uma conta User ativa antes de operações administrativas. */
    private function authenticatedUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->is_active, 403);

        return $user;
    }
}
