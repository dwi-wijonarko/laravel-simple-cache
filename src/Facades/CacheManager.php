<?php

namespace DwiWijonarko\SimpleCache\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \DwiWijonarko\SimpleCache\CacheManager tags(array|string $tags)
 * @method static \DwiWijonarko\SimpleCache\CacheManager ttl($ttl)
 * @method static \DwiWijonarko\SimpleCache\CacheManager store(string $store)
 * @method static mixed remember(string $key, \Closure $callback, $ttl = null)
 * @method static mixed rememberForever(string $key, \Closure $callback)
 * @method static bool put(string $key, $value, $ttl = null)
 * @method static mixed get(string $key, $default = null)
 * @method static bool has(string $key)
 * @method static bool forget(string $key)
 * @method static bool flush()
 * @method static int clearByPattern(string $pattern)
 * @method static void warm(array $warmers)
 * @method static array stats()
 */
class CacheManager extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'simple-cache';
    }
}
