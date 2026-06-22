<?php

namespace App\Providers;

use Illuminate\Support\Str;
use App\Models\Notification;
use View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register()
    {
        //
        
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        Str::macro('limit', function ($value, $limit = 100, $end = '...') {
            return Str::limit($value, $limit, $end);
        });
            $notifications = Notification::orderBy('created_at', 'desc')->get(); 
            View::share('notifications', $notifications);
    }
}
