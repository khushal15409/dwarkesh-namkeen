<?php

namespace App\Providers;

use App\Services\Catalogue;
use App\Services\StoreSettings;
use Illuminate\Support\Facades\View;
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
        // Admin-managed settings and catalogue replace the demo data from public/js/data.js on every storefront page.
        View::composer('partials.scripts', function ($view) {
            $view->with('storeConfig', app(StoreSettings::class)->forStorefront());
            $view->with('catalogue', app(Catalogue::class)->forStorefront());
        });
    }
}
