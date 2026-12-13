<?php

namespace App\Providers;

use Illuminate\{
    Support\ServiceProvider,
    Support\Facades\DB,
    Support\Facades\URL
};
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        \Illuminate\Support\Facades\Schema::defaultStringLength(191);
        Paginator::useBootstrap();

        if (env('APP_ENV') !== 'local') {
            URL::forceScheme('https');
        }

        // Set default {lang} for all named routes so route() helpers work
        // without needing to pass ['lang' => ...] every time.
        URL::defaults(['lang' => app()->getLocale() ?: 'ar']);

        view()->composer('*', function ($settings) {
            $settings->with('setting', DB::table('settings')->find(1));
            $settings->with('extra_settings', DB::table('extra_settings')->find(1));
            $settings->with('menus', DB::table('menus')->find(1));
            $settings->with('home_customize', DB::table('home_cutomizes')->first());

            if (!session()->has('visit_recorded')) {
                view()->share('visit', 1);
                session()->put('visit_recorded', 1);
            }
        });
    }

    public function register()
    {
        \Laravel\Sanctum\Sanctum::ignoreMigrations();
    }
}