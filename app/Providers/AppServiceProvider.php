<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('admin-access', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('doctor-access', function (User $user) {
            return $user->role === 'doctor';
        });

        Gate::define('patient-access', function (User $user) {
            return $user->role === 'patient';
        });
    }
}
