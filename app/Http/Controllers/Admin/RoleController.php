<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function __construct(private ActivityLogger $activityLogger) {}

    /** Lista os perfis com a quantidade de contas associadas. */
    public function index(): View
    {
        $roles = Role::query()
            ->withCount('users')
            ->orderByDesc('is_system')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.roles.list.index', compact('roles'));
    }

    /**
     * Abre o formulário com apenas as permissões que o ator pode delegar.
     *
     * O perfil de sistema recebe o catálogo completo; os restantes perfis veem
     * somente os direitos que já possuem.
     */
    public function create(Request $request): View
    {
        $permissionGroups = $this->permissionGroupsFor($this->authenticatedUser($request));

        return view('admin.roles.create.index', [
            'permissionGroups' => $permissionGroups,
            'loginRoutes' => $this->availableLoginRoutes(),
            'role' => null,
        ]);
    }

    /**
     * Valida e cria um perfil numa transação com o respetivo registo de auditoria.
     *
     * A lista recebida é validada contra o catálogo e contra as permissões do
     * ator para impedir chaves inventadas ou delegação de direitos superiores.
     */
    public function store(Request $request): RedirectResponse
    {
        $actor = $this->authenticatedUser($request);
        $loginRoutes = $this->availableLoginRoutes();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')],
            'description' => ['nullable', 'string', 'max:255'],
            'login_route' => ['nullable', 'string', Rule::in(array_keys($loginRoutes))],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['required', 'string', Rule::in($this->permissionKeysFor($actor))],
        ]);

        $role = DB::transaction(function () use ($data, $request): Role {
            // A ausência de caixas marcadas representa um perfil sem permissões.
            $role = Role::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'permissions' => array_values(array_unique($data['permissions'] ?? [])),
                'login_route' => $data['login_route'] ?? null,
            ]);

            $this->activityLogger->record(
                $request->user(),
                'roles.created',
                "Perfil {$role->name} criado.",
                $role,
                ['permissions' => $role->permissions, 'login_route' => $role->login_route],
            );

            return $role;
        });

        return redirect()->route('roles.index')->with('success', 'Perfil criado com sucesso.');
    }

    /**
     * Mostra o destino de login do perfil e as permissões que o ator pode gerir.
     *
     * O perfil de sistema mantém nome e permissões protegidos; apenas o destino
     * de login pode ser alterado.
     */
    public function edit(Request $request, Role $role): View
    {
        $actor = $this->authenticatedUser($request);
        $permissionGroups = [];

        if (! $role->is_system) {
            $permissionKeys = $this->permissionKeysFor($actor);
            abort_if(array_diff($role->permissions ?? [], $permissionKeys) !== [], 403);
            $permissionGroups = $this->permissionGroupsFor($actor);
        }

        return view('admin.roles.edit.index', [
            'loginRoutes' => $this->availableLoginRoutes(),
            'permissionGroups' => $permissionGroups,
            'role' => $role,
        ]);
    }

    /** Atualiza o destino de login e, em perfis comuns, nome, descrição e permissões. */
    public function update(Request $request, Role $role): RedirectResponse
    {
        $actor = $this->authenticatedUser($request);
        $loginRoutes = $this->availableLoginRoutes();

        if ($role->is_system) {
            $data = $request->validate([
                'login_route' => ['nullable', 'string', Rule::in(array_keys($loginRoutes))],
            ]);

            DB::transaction(function () use ($data, $request, $role): void {
                $role->update(['login_route' => $data['login_route'] ?? null]);

                $this->activityLogger->record(
                    $request->user(),
                    'roles.login_route.updated',
                    "Destino de login do perfil {$role->name} atualizado.",
                    $role,
                    ['login_route' => $role->login_route],
                );
            });

            return redirect()->route('roles.index')->with('success', 'Destino de login atualizado com sucesso.');
        }

        $permissionKeys = $this->permissionKeysFor($actor);
        abort_if(array_diff($role->permissions ?? [], $permissionKeys) !== [], 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->ignore($role->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'login_route' => ['nullable', 'string', Rule::in(array_keys($loginRoutes))],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['required', 'string', Rule::in($permissionKeys)],
        ]);

        DB::transaction(function () use ($data, $request, $role): void {
            $role->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'permissions' => array_values(array_unique($data['permissions'] ?? [])),
                'login_route' => $data['login_route'] ?? null,
            ]);

            $this->activityLogger->record(
                $request->user(),
                'roles.updated',
                "Perfil {$role->name} atualizado.",
                $role,
                ['permissions' => $role->permissions, 'login_route' => $role->login_route],
            );
        });

        return redirect()->route('roles.index')->with('success', 'Perfil atualizado com sucesso.');
    }

    /**
     * Apaga apenas perfis comuns que não estejam atribuídos a nenhuma conta.
     *
     * O perfil Administrador é protegido e nunca pode ser removido pelo CRUD.
     */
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
     * Constrói as chaves "módulo.ação" aceites pelos formulários de perfil.
     *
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
     * Limita as chaves possíveis ao conjunto que o ator já pode conceder.
     *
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
     * Filtra o catálogo por permissões autorizadas para apresentar os controlos corretos.
     *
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

    /**
     * Lists named, static GET routes that can be used as post-login destinations.
     *
     * @return array<string, string>
     */
    private function availableLoginRoutes(): array
    {
        $routes = [];

        foreach (Route::getRoutes()->getRoutes() as $route) {
            $name = $route->getName();

            if ($name !== null
                && in_array('GET', $route->methods(), true)
                && ! str_contains($route->uri(), '{')) {
                $routes[$name] = $route->uri();
            }
        }

        ksort($routes);

        return $routes;
    }

    /** Garante que a requisição parte de uma conta ativa do modelo User. */
    private function authenticatedUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User && $user->is_active, 403);

        return $user;
    }
}
