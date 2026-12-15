<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\Order;
use App\Services\Catalogue;
use App\Services\SiteTexts;
use App\Services\StoreSettings;
use App\Translation\SiteTextLoader;
use App\View\Composers\StorefrontComposer;
use Illuminate\Contracts\Translation\Loader;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Read once per request; both forget themselves when the admin saves.
        $this->app->scoped(Catalogue::class);
        $this->app->scoped(StoreSettings::class);

        // Storefront wording edited in the admin (Website text) is laid over lang/<lang>/dn.php.
        $this->app->singleton(SiteTexts::class);
        $this->app->extend('translation.loader', fn (Loader $files, $app) => new SiteTextLoader($files, $app->make(SiteTexts::class)));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', StorefrontComposer::class);
        // Page bodies read store settings (minimum order, contact details) too.
        View::composer(['home.*', 'pages.*'], fn ($view) => $view->with('store', app(StoreSettings::class)));

        // Counts shown next to admin sidebar items, keyed by the item's route.
        View::composer(['admin.partials.sidebar', 'admin.partials.topbar'], function ($view) {
            $view->with('navBadges', once(fn () => [
                'admin.orders.index' => Order::query()->new()->count(),
                'admin.messages.index' => ContactMessage::query()->unread()->count(),
            ]));
        });
    }
}
