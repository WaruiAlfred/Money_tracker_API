<?php

namespace App\Providers;

use Dedoc\Scramble\Scramble;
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
        // Allow public access to API documentation in all environments.
        // This is a public API with no authentication, so docs are open to everyone.
        Scramble::auth(function () {
            return true;
        });
    }
}
