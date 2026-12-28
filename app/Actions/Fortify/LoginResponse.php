<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Laravel\Fortify\Fortify;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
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

        $user->loadMissing('role');

        if ($user->role?->login_route) {
            return redirect()->route($user->role->login_route);
        }

        return redirect()->intended(Fortify::redirects('login'));
    }
}
