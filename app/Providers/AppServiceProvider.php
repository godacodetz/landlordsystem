<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Share notifications globally to all views
    View::composer('*', function ($view) {
        if (Auth::check()) {
            $notifications = Notification::where('user_id', Auth::id())
                                         ->latest()
                                         ->take(10)
                                         ->get();
        } else {
            $notifications = collect(); // empty collection kwa guest
        }
        
        $view->with('notifications', $notifications);
    });
    }
}
