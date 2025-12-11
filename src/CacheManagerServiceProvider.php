<?php

namespace DwiWijonarko\SimpleCache;

use Illuminate\Support\ServiceProvider;
use DwiWijonarko\SimpleCache\Console\Commands\CacheWarmCommand;
use DwiWijonarko\SimpleCache\Console\Commands\CacheClearTagCommand;
use DwiWijonarko\SimpleCache\Console\Commands\CacheStatsCommand;

class CacheManagerServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__ . '/config/simple-cache.php',
            'simple-cache'
        );

        $this->app->singleton('simple-cache', function ($app) {
            return new CacheManager();
        });
    }

    public function boot()
    {
        if ($this->app->runningInConsole()) {
            // Publish config
            $this->publishes([
                __DIR__ . '/config/simple-cache.php' => config_path('simple-cache.php'),
            ], 'simple-cache-config');

            // Publish views
            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/simple-cache'),
            ], 'simple-cache-views');

            // Register commands
            $this->commands([
                CacheWarmCommand::class,
                CacheClearTagCommand::class,
                CacheStatsCommand::class,
            ]);
        }

        // Load views
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'simple-cache');

        // Load routes
        if (config('simple-cache.dashboard_enabled', true)) {
            $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        }
    }
}
