<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class InitialAdministratorController extends Controller
{
    public function __construct(private ActivityLogger $activityLogger) {}

    public function create(): View
    {
        $role = $this->administratorRole();
        $this->ensureSetupIsAvailable(request(), $role);

        return view('auth.setup-administrator');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'confirmed', Password::default()],
        ]);

        DB::transaction(function () use ($data, $request): void {
            $role = $this->administratorRole(lockForUpdate: true);
            $this->ensureSetupIsAvailable($request, $role);

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);
            $user->role()->associate($role);
            $user->save();

            $this->activityLogger->record(
                $user,
                'auth.admin_bootstrapped',
                'Criou a primeira conta de administrador pelo assistente inicial.',
                $user,
            );
        });

        return redirect()->route('login')
            ->with('status', 'Conta de administrador criada. Inicie sessão para continuar.');
    }

    private function administratorRole(bool $lockForUpdate = false): Role
    {
        $query = Role::query()->where('is_system', true);

        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        return $query->firstOrFail();
    }

    private function ensureSetupIsAvailable(Request $request, Role $role): void
    {
        abort_unless(
            app()->environment('local') && in_array($request->ip(), ['127.0.0.1', '::1'], true),
            404,
        );

        abort_if(
            User::query()->where('role_id', $role->id)->where('is_active', true)->exists(),
            404,
        );
    }
}
