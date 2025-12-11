<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Cache TTL
    |--------------------------------------------------------------------------
    |
    | Default time-to-live for cached items in seconds.
    |
    */
    'default_ttl' => env('CACHE_TTL', 3600), // 1 hour

    /*
    |--------------------------------------------------------------------------
    | Auto Clear on Save/Delete
    |--------------------------------------------------------------------------
    |
    | Automatically clear cache when models are saved or deleted.
    |
    */
    'auto_clear_on_save' => true,
    'auto_clear_on_delete' => true,

    /*
    |--------------------------------------------------------------------------
    | Dashboard Settings
    |--------------------------------------------------------------------------
    |
    | Enable/disable dashboard and set middleware.
    |
    */
    'dashboard_enabled' => env('CACHE_DASHBOARD_ENABLED', true),
    'dashboard_route' => 'cache-dashboard',
    'dashboard_middleware' => ['web', 'auth'],

    /*
    |--------------------------------------------------------------------------
    | Cache Warmers
    |--------------------------------------------------------------------------
    |
    | Define cache keys to warm up on application boot or via command.
    | Format: 'cache_key' => ['callback' => Closure, 'tags' => [], 'ttl' => 3600]
    |
    */
    'warmers' => [
        // Example:
        // 'homepage:stats' => [
        //     'callback' => fn() => \App\Models\User::count(),
        //     'tags' => ['homepage', 'stats'],
        //     'ttl' => 3600,
        // ],
    ],
];
