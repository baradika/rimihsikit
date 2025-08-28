<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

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
    public function boot(): void
    {
        Gate::define('admin', fn ($user) => $user && $user->role === 'admin');
        Gate::define('operator', fn ($user) => $user && in_array($user->role, ['operator', 'admin']));
        Gate::define('dokter', fn ($user) => $user && in_array($user->role, ['dokter', 'admin']));
        Gate::define('user', fn ($user) => $user && in_array($user->role, ['user', 'admin']));
    }
}
