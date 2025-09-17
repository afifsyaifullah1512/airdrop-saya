<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        // Add global CSS for Filament
        View::composer('filament*', function ($view) {
            $view->with('layoutFixCss', asset('css/layout-fix.css'));
        });
    }
}
