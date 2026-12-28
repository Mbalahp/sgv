<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Traduz o nome da rota administrativa para uma permissão e bloqueia acessos
 * que o perfil autenticado não possui.
 */
class EnsureUserHasPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $routeName = $request->route()?->getName();

        // Rotas administrativas sem utilizador ou sem nome conhecido falham fechadas.
        abort_unless($user && $routeName, 403);

        $permission = $this->permissionForRouteName($routeName);
        abort_unless($permission !== null, 403);
        abort_unless($user->hasPermission($permission), 403);

        return $next($request);
    }

    public function permissionForRouteName(string $routeName): ?string
    {
        // As duas rotas do painel pertencem ao módulo dashboard, embora tenham nomes diferentes.
        if (in_array($routeName, ['admin.dashboard', 'admin.dashboard.chart-data'], true)) {
            return 'dashboard.view';
        }

        [$resource, $routeAction] = array_pad(explode('.', $routeName, 2), 2, '');
        // A ação da rota é normalizada para uma das permissões do catálogo.
        $action = match ($routeAction) {
            'index', 'show', 'findByCode' => 'view',
            'create', 'store' => 'create',
            'edit', 'update', 'approve', 'reject' => 'update',
            'destroy' => 'delete',
            'report', 'singlepdf' => 'report',
            default => '',
        };

        // Rotas ainda não incluídas no catálogo não recebem uma permissão.
        if ($action === '' || ! array_key_exists($action, config("permissions.{$resource}", []))) {
            return null;
        }

        return "{$resource}.{$action}";
    }
}
