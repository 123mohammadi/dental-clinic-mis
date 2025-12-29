<?php

namespace App\Providers;

use App\Models\Patient;
use App\Observers\PatientObserver;
use Illuminate\Support\Facades\Gate;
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
    public function boot(): void
    {
        Patient::observe(PatientObserver::class);

        Gate::before(function ($user, $ability) {
            if ($user->isAdmin()) {
                return true;
            }
        });

        // Define role-based gates
        Gate::define('role', function ($user, $roles) {
            if (is_string($roles)) {
                $roles = explode(',', $roles);
            }
            return in_array($user->role, $roles);
        });
    }
}
