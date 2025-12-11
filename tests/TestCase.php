<?php

namespace DwiWijonarko\SimpleCache\Tests;

use Orchestra\Testbench\TestCase as BaseTestCase;
use DwiWijonarko\SimpleCache\CacheManagerServiceProvider;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app)
    {
        return [
            CacheManagerServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app)
    {
        return [
            'CacheManager' => \DwiWijonarko\SimpleCache\Facades\CacheManager::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        // Setup default cache configuration
        $app['config']->set('cache.default', 'array');
        $app['config']->set('cache.stores.array', [
            'driver' => 'array',
        ]);
    }
}
