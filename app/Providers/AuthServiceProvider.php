<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Property;
use App\Policies\PropertyPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
        Property::class => PropertyPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Define Gates for roles
        Gate::define('isAdmin', fn($user) => $user->role === 'admin');
        Gate::define('isLandlord', fn($user) => $user->role === 'landlord');
        Gate::define('isManager', fn($user) => $user->role === 'manager');
        Gate::define('isCashier', fn($user) => $user->role === 'cashier');
        Gate::define('isTenant', fn($user) => $user->role === 'tenant');
    }
}
