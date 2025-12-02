<?php

namespace Belalwesam\LaravelMigrations;

use Illuminate\Support\ServiceProvider;

class LaravelMigrationsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Make package migrations automatically available to artisan migrate
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        // Optional: allow users to publish migrations into their app/migrations
        $this->publishes([
            __DIR__ . '/../database/migrations/' => database_path('migrations')
        ], 'migrations');
    }

    public function register(): void
    {
        //
    }
}
