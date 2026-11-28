<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        // Production traffic is always served over TLS by the host's proxy.
        if (! $this->app->isLocal()) {
            URL::forceScheme('https');
        }

        // The shared layout (navbar/footer) and the CV page both need the
        // profile, so it is exposed to every view from one config source.
        View::share('profile', config('profile'));
    }
}
