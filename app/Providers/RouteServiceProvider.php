<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Redirect user after login based on role.
     */
public const HOME = '/dashboard';

public static function home()
{
    $user = auth()->user();

    if ($user) {
        switch ($user->role) {
            case 'admin':
                return route('admin.dashboard');
            case 'landlord':
                return route('landlord.dashboard');
            case 'manager':
                return route('manager.dashboard');
            case 'cashier':
                return route('cashier.dashboard');
            case 'tenant':
                return route('tenant.dashboard');
            default:
                return self::HOME;
        }
    }

    return self::HOME;
}

    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::prefix('api')
                ->middleware('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by(optional($request->user())->id ?: $request->ip());
        });
    }
}
