<?php

namespace DwiWijonarko\SimpleCache\Console\Commands;

use Illuminate\Console\Command;
use DwiWijonarko\SimpleCache\Facades\CacheManager;

class CacheClearTagCommand extends Command
{
    protected $signature = 'cache:clear-tag {tags* : Cache tags to clear}';
    protected $description = 'Clear cache by tags';

    public function handle()
    {
        $tags = $this->argument('tags');

        $this->info('Clearing cache for tags: ' . implode(', ', $tags));

        try {
            CacheManager::tags($tags)->flush();
            $this->info('Cache cleared successfully!');
        } catch (\Exception $e) {
            $this->error('Failed to clear cache: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
