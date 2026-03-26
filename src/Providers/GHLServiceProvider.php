<?php

namespace Dwoodard\GHL\Providers;

use Dwoodard\GHL\GHLService;
use Illuminate\Support\ServiceProvider;

class GHLServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Publish config
        $this->mergeConfigFrom(__DIR__.'/../../config/ghl.php', 'ghl');

        // Register as singleton
        $this->app->singleton('ghl', function ($app) {
            return new GHLService;
        });

        // Allow dependency injection
        $this->app->singleton(GHLService::class, function ($app) {
            return $app->make('ghl');
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Publish config
        $this->publishes([
            __DIR__.'/../../config/ghl.php' => config_path('ghl.php'),
        ], 'ghl-config');
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return ['ghl', GHLService::class];
    }
}
