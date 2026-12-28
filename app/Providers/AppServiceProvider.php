<?php

// AUTOCOMMENT: Implementa a lógica relacionada a AppServiceProvider.

namespace App\Providers;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(ActivityLogger $activityLogger): void
    {
        Event::listen(Login::class, function (Login $event) use ($activityLogger): void {
            if ($event->user instanceof User) {
                $activityLogger->record($event->user, 'auth.login', 'Iniciou sessão.');
            }
        });

        Event::listen(Logout::class, function (Logout $event) use ($activityLogger): void {
            if ($event->user instanceof User) {
                $activityLogger->record($event->user, 'auth.logout', 'Terminou sessão.');
            }
        });
    }
}
