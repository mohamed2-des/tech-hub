<?php

namespace App\Providers;

use App\Models\Admin\Admin;
use App\Models\User\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Define gate for super_admin - bypass all checks
        Gate::before(function (Admin $admin, string $ability) {
            if ($admin->hasRole('super_admin')) {
                return true;
            }
        });
    }
}

