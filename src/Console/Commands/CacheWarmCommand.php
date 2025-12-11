<?php

namespace DwiWijonarko\SimpleCache\Console\Commands;

use Illuminate\Console\Command;
use DwiWijonarko\SimpleCache\Facades\CacheManager;

class CacheWarmCommand extends Command
{
    protected $signature = 'cache:warm {--force : Force warming even if cache exists}';
    protected $description = 'Warm up application cache';

    public function handle()
    {
        $this->info('Starting cache warming...');

        $warmers = config('simple-cache.warmers', []);

        if (empty($warmers)) {
            $this->warn('No cache warmers configured in simple-cache.php');
            return 0;
        }

        $bar = $this->output->createProgressBar(count($warmers));
        $bar->start();

        foreach ($warmers as $key => $config) {
            if ($this->option('force')) {
                CacheManager::forget($key);
            }

            try {
                CacheManager::warm([$key => $config]);
                $bar->advance();
            } catch (\Exception $e) {
                $this->error("\nFailed to warm cache for key: {$key}");
                $this->error($e->getMessage());
            }
        }

        $bar->finish();
        $this->newLine();
        $this->info('Cache warming completed!');

        return 0;
    }
}
