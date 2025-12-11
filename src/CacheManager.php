<?php

namespace DwiWijonarko\SimpleCache;

use Illuminate\Support\Facades\Cache;
use Closure;

class CacheManager
{
    protected $tags = [];
    protected $ttl = null;
    protected $store = null;

    /**
     * Set cache tags
     */
    public function tags(array|string $tags): self
    {
        $this->tags = is_array($tags) ? $tags : [$tags];
        return $this;
    }

    /**
     * Set TTL in seconds or use Carbon instance
     */
    public function ttl($ttl): self
    {
        $this->ttl = $ttl;
        return $this;
    }

    /**
     * Set cache store
     */
    public function store(string $store): self
    {
        $this->store = $store;
        return $this;
    }

    /**
     * Remember cache value with tags
     */
    public function remember(string $key, Closure $callback, $ttl = null)
    {
        $cache = $this->getCacheInstance();
        $ttl = $ttl ?? $this->ttl ?? config('simple-cache.default_ttl', 3600);

        $value = $cache->remember($key, $ttl, $callback);

        $this->reset();

        return $value;
    }

    /**
     * Remember forever
     */
    public function rememberForever(string $key, Closure $callback)
    {
        $cache = $this->getCacheInstance();

        $value = $cache->rememberForever($key, $callback);

        $this->reset();

        return $value;
    }

    /**
     * Put value in cache
     */
    public function put(string $key, $value, $ttl = null): bool
    {
        $cache = $this->getCacheInstance();
        $ttl = $ttl ?? $this->ttl ?? config('simple-cache.default_ttl', 3600);

        $result = $cache->put($key, $value, $ttl);

        $this->reset();

        return $result;
    }

    /**
     * Get value from cache
     */
    public function get(string $key, $default = null)
    {
        $cache = $this->getCacheInstance();

        $value = $cache->get($key, $default);

        $this->reset();

        return $value;
    }

    /**
     * Check if cache exists
     */
    public function has(string $key): bool
    {
        $cache = $this->getCacheInstance();

        $exists = $cache->has($key);

        $this->reset();

        return $exists;
    }

    /**
     * Forget cache key
     */
    public function forget(string $key): bool
    {
        $cache = $this->getCacheInstance();

        $result = $cache->forget($key);

        $this->reset();

        return $result;
    }

    /**
     * Flush cache by tags
     */
    public function flush(): bool
    {
        if (empty($this->tags)) {
            return Cache::store($this->store)->flush();
        }

        $cache = $this->getCacheInstance();

        $result = $cache->flush();

        $this->reset();

        return $result;
    }

    /**
     * Clear cache by pattern
     */
    public function clearByPattern(string $pattern): int
    {
        $store = $this->store ?? config('cache.default');
        $driver = config("cache.stores.{$store}.driver");

        if ($driver !== 'redis') {
            throw new \Exception('Pattern clearing only supported for Redis driver');
        }

        $redis = Cache::store($store)->getStore()->connection();
        $keys = $redis->keys($pattern);

        $deleted = 0;
        foreach ($keys as $key) {
            if ($redis->del($key)) {
                $deleted++;
            }
        }

        return $deleted;
    }

    /**
     * Warm cache with predefined keys
     */
    public function warm(array $warmers): void
    {
        foreach ($warmers as $key => $config) {
            if (!isset($config['callback'])) {
                continue;
            }

            $tags = $config['tags'] ?? [];
            $ttl = $config['ttl'] ?? config('simple-cache.default_ttl', 3600);

            if (!empty($tags)) {
                $this->tags($tags);
            }

            $this->remember($key, $config['callback'], $ttl);
        }
    }

    /**
     * Get cache statistics
     */
    public function stats(): array
    {
        $store = $this->store ?? config('cache.default');
        $driver = config("cache.stores.{$store}.driver");

        $stats = [
            'driver' => $driver,
            'store' => $store,
            'tags_support' => in_array($driver, ['redis', 'memcached', 'array']),
        ];

        if ($driver === 'redis') {
            $redis = Cache::store($store)->getStore()->connection();
            $info = $redis->info();

            $stats['memory_used'] = $info['used_memory_human'] ?? 'N/A';
            $stats['total_keys'] = $redis->dbSize();
            $stats['hits'] = $info['keyspace_hits'] ?? 0;
            $stats['misses'] = $info['keyspace_misses'] ?? 0;
        }

        return $stats;
    }

    /**
     * Get cache instance with tags if provided
     */
    protected function getCacheInstance()
    {
        $cache = $this->store ? Cache::store($this->store) : Cache::store();

        if (!empty($this->tags)) {
            return $cache->tags($this->tags);
        }

        return $cache;
    }

    /**
     * Reset the builder state
     */
    protected function reset(): void
    {
        $this->tags = [];
        $this->ttl = null;
        $this->store = null;
    }
}
