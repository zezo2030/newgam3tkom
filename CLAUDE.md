# newgam3tkom (جمعتكم) Development Guidelines

Auto-generated from all feature plans. Last updated: 2026-05-18

## Active Technologies

- PHP 8.3, Laravel 11 (monolith: public website + JSON API + Filament admin dashboard)
- Laravel Sanctum (API token auth)
- Filament 3 (admin panel at `/admin`)
- Vite (asset build — JS/CSS)
- Pest/PHPUnit (tests)
- MySQL 8.0

## Project Structure

```text
app/
├── Filament/Resources/    # PathResource, CategoryResource, GameResource,
│                          # QuestionResource, UserResource, SeasonResource
├── Http/
│   ├── Controllers/Api/   # Public catalog + auth + admin JSON endpoints
│   ├── Controllers/Web/   # Blade page controllers
│   ├── Middleware/        # EnsureUserIsAdmin
│   └── Resources/         # API JSON resources (hides correct_index)
├── Models/                # Path, Category, Game, Question, User,
│                          # UserProgress, Activity, Season
├── Observers/             # CatalogObserver (cache invalidation)
├── Providers/             # AppServiceProvider (rate limiting)
└── Services/              # ScoringService, StreakService, LeaderboardService

database/
├── factories/             # Model factories for tests
├── migrations/            # All 8 entities + Sanctum/cache/session tables
└── seeders/               # CatalogSeeder (parses index.html), AdminUserSeeder

resources/
├── css/app.css            # Extracted from index.html prototype (RTL, Arabic)
├── js/app.js              # Axios setup
├── js/play.js             # Game play screen: questions, timers, API submit
└── views/                 # Blade: layouts, home, path, category, game,
                           # leaderboard, profile, auth/login, auth/signup

routes/
├── api.php                # /api/* — catalog, auth, submit, admin
└── web.php                # Public website + session auth routes

tests/
├── Feature/               # API endpoint tests + admin tests
└── Unit/                  # ScoringService, StreakService unit tests

specs/001-jamatkom-platform/
├── spec.md, plan.md, data-model.md, research.md, quickstart.md, tasks.md
└── contracts/rest-api.md
```

## Commands

```bash
# Install dependencies
composer install
npm install

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate

# Seed catalog from index.html prototype + create admin user
php artisan db:seed

# Build front-end assets
npm run build        # production
npm run dev          # Vite dev server with HMR

# Start development server
php artisan serve

# Run all tests (Pest)
php artisan test

# Format PHP code (Pint)
./vendor/bin/pint
```

## Environment Variables (key ones)

```ini
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_DATABASE=jamatkom
CACHE_STORE=database      # use redis under load
SESSION_DRIVER=database
ADMIN_EMAIL=admin@jamatkom.local   # seeder default
ADMIN_PASSWORD=changeme123         # change before production
```

## Code Style

- PHP 8.3 / Laravel 11 conventions; enforced by `pint.json`
- Arabic-only RTL UI — all user-facing strings in Arabic
- **FR-007 invariant**: `correct_index` MUST NOT appear in any `GET` response or Blade template — only in submit responses and admin write endpoints
- Rate limits: auth 5/min, submit 30/min, general API 60/min (configured in AppServiceProvider)

## Recent Changes

- 001-jamatkom-platform: Full implementation complete (Phases 1–8)
  - Public website (Blade, RTL Arabic), JSON REST API, Filament admin dashboard
  - Seasons, user management, leaderboard, activity feed, scoring, streaks

<!-- MANUAL ADDITIONS START -->
<!-- MANUAL ADDITIONS END -->
