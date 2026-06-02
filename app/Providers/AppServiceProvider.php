<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Game;
use App\Models\Path;
use App\Models\Question;
use App\Observers\CatalogObserver;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Path::observe(CatalogObserver::class);
        Category::observe(CatalogObserver::class);
        Game::observe(CatalogObserver::class);
        Question::observe(CatalogObserver::class);

        $this->configureRateLimiting();
    }

    /**
     * Rate limiting per contracts/rest-api.md (FR-029).
     * Defaults read from .env so they can be tuned without code changes.
     */
    protected function configureRateLimiting(): void
    {
        // General API — 60 req/min per user or IP
        RateLimiter::for('api', function (Request $request) {
            $limit = (int) config('app.rate_limit_api', 60);

            return Limit::perMinute($limit)->by(
                $request->user()?->id ?: $request->ip()
            );
        });

        // Auth (signup / login) — 5 req/min per IP (brute-force protection)
        RateLimiter::for('auth', function (Request $request) {
            $limit = (int) config('app.rate_limit_auth', 5);

            return Limit::perMinute($limit)->by($request->ip());
        });

        // Game submit — 30 req/min per user or IP
        RateLimiter::for('submit', function (Request $request) {
            $limit = (int) config('app.rate_limit_submit', 30);

            return Limit::perMinute($limit)->by(
                $request->user()?->id ?: $request->ip()
            );
        });
    }
}
