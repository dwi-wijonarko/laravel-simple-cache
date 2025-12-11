<?php

use Illuminate\Support\Facades\Route;
use DwiWijonarko\SimpleCache\Http\Controllers\CacheDashboardController;

Route::middleware(config('simple-cache.dashboard_middleware', ['web', 'auth']))
    ->prefix(config('simple-cache.dashboard_route', 'cache-dashboard'))
    ->group(function () {
        Route::get('/', [CacheDashboardController::class, 'index'])->name('cache-dashboard');
        Route::post('/clear-tag', [CacheDashboardController::class, 'clearTag'])->name('cache-dashboard.clear-tag');
        Route::post('/clear-pattern', [CacheDashboardController::class, 'clearPattern'])->name('cache-dashboard.clear-pattern');
        Route::post('/warm', [CacheDashboardController::class, 'warm'])->name('cache-dashboard.warm');
    });
