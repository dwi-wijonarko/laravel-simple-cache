<?php

namespace DwiWijonarko\SimpleCache\Http\Controllers;

use Illuminate\Routing\Controller;
use DwiWijonarko\SimpleCache\Facades\CacheManager;
use Illuminate\Http\Request;

class CacheDashboardController extends Controller
{
    public function index()
    {
        $stats = CacheManager::stats();

        return view('simple-cache::dashboard', [
            'stats' => $stats,
        ]);
    }

    public function clearTag(Request $request)
    {
        $tag = $request->input('tag');

        if (!$tag) {
            return back()->with('error', 'Tag is required');
        }

        try {
            CacheManager::tags($tag)->flush();
            return back()->with('success', "Cache cleared for tag: {$tag}");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function clearPattern(Request $request)
    {
        $pattern = $request->input('pattern');

        if (!$pattern) {
            return back()->with('error', 'Pattern is required');
        }

        try {
            $deleted = CacheManager::clearByPattern($pattern);
            return back()->with('success', "Cleared {$deleted} cache keys matching pattern: {$pattern}");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function warm()
    {
        try {
            $warmers = config('simple-cache.warmers', []);
            CacheManager::warm($warmers);
            return back()->with('success', 'Cache warmed successfully!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
