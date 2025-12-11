<?php

use DwiWijonarko\SimpleCache\CacheManager;

if (!function_exists('simple_cache')) {
    /**
     * Get CacheManager instance
     */
    function simple_cache(): CacheManager
    {
        return app('simple-cache');
    }
}

if (!function_exists('cache_tags')) {
    /**
     * Quick helper for tagged cache
     */
    function cache_tags(array|string $tags): CacheManager
    {
        return simple_cache()->tags($tags);
    }
}
