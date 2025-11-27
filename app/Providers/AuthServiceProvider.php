<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Gate::define('switch_to_ADMIN', function ($user) {
            return $user->hasRole('ADMIN');
        });

        Gate::define('switch_to_PENGIRIM', function ($user) {
            return $user->hasRole('PENGIRIM');
        });

        Gate::define('switch_to_ADMINISTRASI', function ($user) {
            return $user->hasRole('ADMINISTRASI');
        });

        Gate::define('switch_to_OPERATOR', function ($user) {
            return $user->hasRole('OPERATOR');
        });
    }
}
