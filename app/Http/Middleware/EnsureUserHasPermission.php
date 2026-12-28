<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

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

        abort_unless($user && $routeName, 403);

        $permission = $this->permissionForRoute($routeName);
        abort_unless($user->hasPermission($permission), 403);

        return $next($request);
    }

    private function permissionForRoute(string $routeName): string
    {
        if (in_array($routeName, ['admin.dashboard', 'admin.dashboard.chart-data'], true)) {
            return 'dashboard.view';
        }

        [$resource, $routeAction] = array_pad(explode('.', $routeName, 2), 2, '');
        $action = match ($routeAction) {
            'index', 'show', 'findByCode' => 'view',
            'create', 'store' => 'create',
            'edit', 'update', 'approve', 'reject' => 'update',
            'destroy' => 'delete',
            'report', 'singlepdf' => 'report',
            default => '',
        };

        abort_unless($action !== '' && array_key_exists($action, config("permissions.{$resource}", [])), 403);

        return "{$resource}.{$action}";
    }
}
