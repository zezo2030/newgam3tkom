<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Invalidates cached catalog responses when any catalog model changes.
 *
 * Uses a catalog version counter: incrementing it causes all versioned
 * cache keys to miss on the next request without requiring driver-specific
 * pattern-delete operations. Old versioned entries expire naturally at TTL.
 *
 * Also clears 'leaderboard' and legacy 'catalog' keys.
 */
class CatalogObserver
{
    public function saved(Model $model): void
    {
        $this->invalidate();
    }

    public function deleted(Model $model): void
    {
        $this->invalidate();
    }

    private function invalidate(): void
    {
        Cache::increment('catalog.version');
        Cache::forget('leaderboard');
        Cache::forget('catalog');
    }
}
