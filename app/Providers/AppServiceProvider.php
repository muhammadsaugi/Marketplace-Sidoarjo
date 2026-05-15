<?php

namespace App\Providers;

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
        // Force HTTPS jika menggunakan Ngrok
        if (str_contains(config('app.url'), 'ngrok-free.app')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Share store settings to all views for global branding (Navbar & Footer)
        // We use a check to prevent errors during migrations
        if (!app()->runningInConsole() && \Illuminate\Support\Facades\Schema::hasTable('store_settings')) {
            $siteSettings = \App\Models\StoreSetting::first();
            \Illuminate\Support\Facades\View::share('siteSettings', $siteSettings);
        }
    }
}
