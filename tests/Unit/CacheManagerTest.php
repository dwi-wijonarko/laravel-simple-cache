<?php

namespace DwiWijonarko\SimpleCache\Tests\Unit;

use DwiWijonarko\SimpleCache\Tests\TestCase;
use DwiWijonarko\SimpleCache\Facades\CacheManager;

class CacheManagerTest extends TestCase
{
    /** @test */
    public function it_can_store_and_retrieve_cache()
    {
        CacheManager::put('test_key', 'test_value');

        $this->assertTrue(CacheManager::has('test_key'));
        $this->assertEquals('test_value', CacheManager::get('test_key'));
    }

    /** @test */
    public function it_can_remember_cache()
    {
        $value = CacheManager::remember('test_remember', function () {
            return 'remembered_value';
        });

        $this->assertEquals('remembered_value', $value);
        $this->assertEquals('remembered_value', CacheManager::get('test_remember'));
    }

    /** @test */
    public function it_can_forget_cache()
    {
        CacheManager::put('test_forget', 'value');
        $this->assertTrue(CacheManager::has('test_forget'));

        CacheManager::forget('test_forget');
        $this->assertFalse(CacheManager::has('test_forget'));
    }

    /** @test */
    public function it_can_use_tags()
    {
        CacheManager::tags(['tag1', 'tag2'])->put('tagged_key', 'tagged_value');

        $value = CacheManager::tags(['tag1', 'tag2'])->get('tagged_key');
        $this->assertEquals('tagged_value', $value);
    }

    /** @test */
    public function it_can_flush_tagged_cache()
    {
        CacheManager::tags('flush_tag')->put('key1', 'value1');
        CacheManager::tags('flush_tag')->put('key2', 'value2');

        CacheManager::tags('flush_tag')->flush();

        $this->assertNull(CacheManager::tags('flush_tag')->get('key1'));
        $this->assertNull(CacheManager::tags('flush_tag')->get('key2'));
    }

    /** @test */
    public function it_returns_cache_stats()
    {
        $stats = CacheManager::stats();

        $this->assertIsArray($stats);
        $this->assertArrayHasKey('driver', $stats);
        $this->assertArrayHasKey('store', $stats);
        $this->assertArrayHasKey('tags_support', $stats);
    }
}
