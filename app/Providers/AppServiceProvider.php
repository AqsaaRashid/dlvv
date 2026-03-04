<?php

namespace App\Providers;
use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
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
    View::composer('*', function ($view) {
        if (auth()->check()) {
            $categories = Category::where('user_id', auth()->id())
                ->orWhere('is_default', 1)
                ->orderBy('is_default', 'desc')
                ->orderBy('main_category')
                ->orderBy('sub_category')
                ->orderBy('name')
                ->get();

            $view->with('categories', $categories);
        } else {
            // Guests see ONLY default categories (if needed)
            $view->with('categories', Category::where('is_default', 1)->get());
        }
    });
}

}
