<?php

namespace App\Actions\Fortify;

use App\Http\Middleware\EnsureUserHasPermission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
    public function __construct(private EnsureUserHasPermission $permissions) {}

    /**
     * @param  Request  $request
     */
    public function toResponse($request): Response
    {
        if ($request->wantsJson()) {
            return response()->json(['two_factor' => false]);
        }

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return redirect()->route($this->landingRoute($user) ?? 'home');
    }

    private function landingRoute(User $user): ?string
    {
        $moduleOrder = array_flip(array_keys(config('permissions', [])));
        $candidates = [];

        foreach (Route::getRoutes()->getRoutes() as $route) {
            $routeName = $route->getName();

            if ($routeName === null
                || ! in_array('GET', $route->methods(), true)
                || str_contains($route->uri(), '{')) {
                continue;
            }

            $permission = $this->permissions->permissionForRouteName($routeName);

            if ($permission === null || ! $user->hasPermission($permission)) {
                continue;
            }

            if ($routeName === 'admin.dashboard') {
                $actionOrder = 0;
            } elseif (str_ends_with($routeName, '.index')) {
                $actionOrder = 0;
            } elseif (str_ends_with($routeName, '.create')) {
                $actionOrder = 1;
            } else {
                continue;
            }

            [$module] = explode('.', $permission, 2);
            $modulePriority = $moduleOrder[$module] ?? null;

            if ($modulePriority === null) {
                continue;
            }

            $candidates[] = [
                'module_order' => $modulePriority,
                'action_order' => $actionOrder,
                'route_name' => $routeName,
            ];
        }

        usort($candidates, static function (array $first, array $second): int {
            return $first['module_order'] <=> $second['module_order']
                ?: $first['action_order'] <=> $second['action_order']
                ?: strcmp($first['route_name'], $second['route_name']);
        });

        return $candidates[0]['route_name'] ?? null;
    }
}
