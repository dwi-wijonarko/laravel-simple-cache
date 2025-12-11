<?php

namespace DwiWijonarko\SimpleCache\Console\Commands;

use Illuminate\Console\Command;
use DwiWijonarko\SimpleCache\Facades\CacheManager;

class CacheStatsCommand extends Command
{
    protected $signature = 'cache:stats';
    protected $description = 'Display cache statistics';

    public function handle()
    {
        $stats = CacheManager::stats();

        $this->info('Cache Statistics');
        $this->newLine();

        $this->table(
            ['Metric', 'Value'],
            [
                ['Driver', $stats['driver']],
                ['Store', $stats['store']],
                ['Tags Support', $stats['tags_support'] ? 'Yes' : 'No'],
                ['Memory Used', $stats['memory_used'] ?? 'N/A'],
                ['Total Keys', $stats['total_keys'] ?? 'N/A'],
                ['Cache Hits', $stats['hits'] ?? 'N/A'],
                ['Cache Misses', $stats['misses'] ?? 'N/A'],
            ]
        );

        return 0;
    }
}
