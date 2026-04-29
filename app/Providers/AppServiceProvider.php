<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Notification;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Events\Login;
use App\Listeners\DetectNewDeviceLogin;
use App\Services\CustomTwoFactorAuthenticationProvider;
use Laravel\Fortify\TwoFactorAuthenticationProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(TwoFactorAuthenticationProvider::class, function ($app) {
            return new CustomTwoFactorAuthenticationProvider($app['encrypter']);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Login Event Listener
        |--------------------------------------------------------------------------
        | When a user logs in, this listener checks whether the device/browser
        | is new. If it is new, a security email notification will be sent.
        */
        Event::listen(Login::class, DetectNewDeviceLogin::class);

        /*
        |--------------------------------------------------------------------------
        | Global View Data
        |--------------------------------------------------------------------------
        */
        View::composer('*', function ($view) {
            $categories = collect();
            $notifications = collect();
            $unreadCount = 0;

            if (auth()->check()) {
                $categories = Category::where('user_id', auth()->id())
                    ->orWhere('is_default', 1)
                    ->orderBy('is_default', 'desc')
                    ->orderBy('main_category')
                    ->orderBy('sub_category')
                    ->orderBy('name')
                    ->get();

                $notifications = Notification::where('user_id', auth()->id())
                    ->latest()
                    ->take(5)
                    ->get();

                $unreadCount = Notification::where('user_id', auth()->id())
                    ->where('is_read', false)
                    ->count();
            } else {
                $categories = Category::where('is_default', 1)->get();
            }

            $view->with([
                'categories'    => $categories,
                'notifications' => $notifications,
                'unreadCount'   => $unreadCount,
            ]);
        });
    }
}