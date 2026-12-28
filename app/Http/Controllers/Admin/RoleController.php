<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function __construct(private ActivityLogger $activityLogger) {}

    public function index(): View
    {
        $roles = Role::query()
            ->withCount('users')
            ->orderByDesc('is_system')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.roles.list.index', compact('roles'));
    }

    public function create(Request $request): View
    {
        $permissionGroups = $this->permissionGroupsFor($this->authenticatedUser($request));

        return view('admin.roles.create.index', [
            'permissionGroups' => $permissionGroups,
            'role' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $actor = $this->authenticatedUser($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['required', 'string', Rule::in($this->permissionKeysFor($actor))],
        ]);

        $role = DB::transaction(function () use ($data, $request): Role {
            $role = Role::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'permissions' => array_values(array_unique($data['permissions'] ?? [])),
            ]);

            $this->activityLogger->record(
                $request->user(),
                'roles.created',
                "Perfil {$role->name} criado.",
                $role,
                ['permissions' => $role->permissions],
            );

            return $role;
        });

        return redirect()->route('roles.index')->with('success', 'Perfil criado com sucesso.');
    }

    public function edit(Request $request, Role $role): View
    {
        abort_if($role->is_system, 403, 'O perfil de administrador do sistema não pode ser editado.');

        $actor = $this->authenticatedUser($request);
        $permissionKeys = $this->permissionKeysFor($actor);
        abort_if(array_diff($role->permissions ?? [], $permissionKeys) !== [], 403);
        $permissionGroups = $this->permissionGroupsFor($actor);

        return view('admin.roles.edit.index', compact('permissionGroups', 'role'));
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        abort_if($role->is_system, 403, 'O perfil de administrador do sistema não pode ser editado.');

        $actor = $this->authenticatedUser($request);
        $permissionKeys = $this->permissionKeysFor($actor);
        abort_if(array_diff($role->permissions ?? [], $permissionKeys) !== [], 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->ignore($role->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['required', 'string', Rule::in($permissionKeys)],
        ]);

        DB::transaction(function () use ($data, $request, $role): void {
            $role->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'permissions' => array_values(array_unique($data['permissions'] ?? [])),
            ]);

            $this->activityLogger->record(
                $request->user(),
                'roles.updated',
                "Perfil {$role->name} atualizado.",
                $role,
                ['permissions' => $role->permissions],
            );
        });

        return redirect()->route('roles.index')->with('success', 'Perfil atualizado com sucesso.');
    }

    public function destroy(Request $request, Role $role): RedirectResponse
    {
        if ($role->is_system) {
            return back()->with('error', 'O perfil de administrador do sistema não pode ser apagado.');
        }

        if ($role->users()->exists()) {
            return back()->with('error', 'Não é possível apagar um perfil atribuído a funcionários.');
        }

        DB::transaction(function () use ($request, $role): void {
            $this->activityLogger->record(
                $request->user(),
                'roles.deleted',
                "Perfil {$role->name} apagado.",
                $role,
                ['permissions' => $role->permissions],
            );

            $role->delete();
        });

        return redirect()->route('roles.index')->with('success', 'Perfil apagado com sucesso.');
    }

    /**
     * @return array<int, string>
     */
    private function permissionKeys(): array
    {
        $keys = [];

        foreach (config('permissions', []) as $module => $actions) {
            foreach (array_keys($actions) as $action) {
                $keys[] = "{$module}.{$action}";
            }
        }

        return $keys;
    }

    /**
     * @return array<int, string>
     */
    private function permissionKeysFor(User $user): array
    {
        if ($user->role?->is_system) {
            return $this->permissionKeys();
        }

        return array_values(array_intersect(
            $this->permissionKeys(),
            $user->role?->permissions ?? [],
        ));
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function permissionGroupsFor(User $user): array
    {
        $allowed = array_flip($this->permissionKeysFor($user));
        $groups = config('permissions', []);

        foreach ($groups as $module => $permissions) {
            foreach (array_keys($permissions) as $action) {
                if (! isset($allowed["{$module}.{$action}"])) {
                    unset($groups[$module][$action]);
                }
            }

            if ($groups[$module] === []) {
                unset($groups[$module]);
            }
        }

        return $groups;
    }

    private function authenticatedUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->is_active, 403);

        return $user;
    }
}
