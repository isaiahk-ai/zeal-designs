<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        // Behind the live-preview proxy, force every generated URL (asset,
        // route, url, storage) to the proxy host over HTTPS. Local Herd
        // (.test over https) and production are unaffected.
        if (app()->environment('local') && request() && str_contains(request()->getHost(), '.e2b.app')) {
            URL::forceRootUrl('https://' . request()->getHost());
            URL::forceScheme('https');
        }
    }
}
