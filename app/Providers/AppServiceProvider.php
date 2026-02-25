<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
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
        // Force HTTPS in production so asset URLs (CSS/JS) are generated
        // with https:// instead of http:// — required when behind Railway's proxy.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Allow public access to Scramble API docs in all environments.
        // $user = null is required — Gate::allows() returns false for unauthenticated
        // requests unless the closure explicitly accepts a nullable user.
        Gate::define('viewApiDocs', function ($user = null) {
            return true;
        });
    }
}
