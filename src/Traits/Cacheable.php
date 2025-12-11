<?php

namespace DwiWijonarko\SimpleCache\Traits;

use DwiWijonarko\SimpleCache\Facades\CacheManager;

trait Cacheable
{
    /**
     * Cache key prefix for this model
     */
    protected function getCachePrefix(): string
    {
        return property_exists($this, 'cachePrefix')
            ? $this->cachePrefix
            : strtolower(class_basename($this));
    }

    /**
     * Cache tags for this model
     */
    protected function getCacheTags(): array
    {
        return property_exists($this, 'cacheTags')
            ? $this->cacheTags
            : [$this->getCachePrefix()];
    }

    /**
     * Cache TTL for this model
     */
    protected function getCacheTtl(): int
    {
        return property_exists($this, 'cacheTtl')
            ? $this->cacheTtl
            : config('simple-cache.default_ttl', 3600);
    }

    /**
     * Remember cached query
     */
    public function scopeCached($query, string $key = null, $ttl = null)
    {
        $key = $key ?? $this->getCachePrefix() . ':all';
        $ttl = $ttl ?? $this->getCacheTtl();

        return CacheManager::tags($this->getCacheTags())
            ->remember($key, function () use ($query) {
                return $query->get();
            }, $ttl);
    }

    /**
     * Remember single model
     */
    public function cacheModel(string $suffix = null, $ttl = null)
    {
        $key = $this->getCachePrefix() . ':' . $this->getKey();
        if ($suffix) {
            $key .= ':' . $suffix;
        }

        $ttl = $ttl ?? $this->getCacheTtl();

        return CacheManager::tags($this->getCacheTags())
            ->remember($key, function () {
                return $this;
            }, $ttl);
    }

    /**
     * Clear cache for this model
     */
    public function clearCache(): void
    {
        CacheManager::tags($this->getCacheTags())->flush();
    }

    /**
     * Boot the trait
     */
    protected static function bootCacheable()
    {
        // Clear cache on model events
        static::saved(function ($model) {
            if (config('simple-cache.auto_clear_on_save', true)) {
                $model->clearCache();
            }
        });

        static::deleted(function ($model) {
            if (config('simple-cache.auto_clear_on_delete', true)) {
                $model->clearCache();
            }
        });
    }
}
