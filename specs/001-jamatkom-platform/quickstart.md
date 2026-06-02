# Quickstart: Jamatkom Platform

**Feature**: 001-jamatkom-platform | **Date**: 2026-05-18

This guide gets the Laravel monolith (public website + JSON API + admin dashboard) running locally.

## Prerequisites

- PHP 8.3 with extensions: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `intl`
- Composer 2.x
- MySQL 8.0
- Node.js 20+ and npm (for Vite asset build)

## Setup

```bash
# 1. Install PHP and JS dependencies
composer install
npm install

# 2. Environment
cp .env.example .env
php artisan key:generate
```

Edit `.env`:

```ini
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_DATABASE=jamatkom
DB_USERNAME=root
DB_PASSWORD=secret
CACHE_STORE=database          # swap to redis under load
SESSION_DRIVER=database
```

```bash
# 3. Create the schema
php artisan migrate

# 4. Seed the catalog from the prototype + create an admin user
php artisan db:seed            # runs CatalogSeeder (parses index.html) + AdminUserSeeder

# 5. Build front-end assets
npm run build                  # or `npm run dev` for hot reload

# 6. Run
php artisan serve              # http://localhost:8000
```

## What you get

| URL | Part |
|-----|------|
| `http://localhost:8000/` | Public website — the six paths, categories, games, play screen |
| `http://localhost:8000/api/routes` | JSON API (see `contracts/rest-api.md`) |
| `http://localhost:8000/admin` | Filament admin dashboard (sign in as the seeded admin) |

Default seeded admin credentials are printed by `AdminUserSeeder` (set them in `.env` before seeding for production).

## Verifying the spec

Map of spec acceptance to a quick check:

- **US1 — browse & play**: open `/`, navigate a path → category → game, answer questions, see a score.
- **US2 — account & progress**: register at `/signup`, play a game, sign out and back in, check `/profile`.
- **US3 — leaderboard/activity**: `GET /api/leaderboard` and `GET /api/activity/live`.
- **US4 — dashboard CRUD**: at `/admin` add a category + game + questions; confirm it appears on `/`.
- **US5 — users/seasons**: at `/admin` search users, toggle role/enabled, create a season.

## Tests

```bash
php artisan test               # Pest: feature (API + Filament) and unit (scoring/streak)
```

Use a separate test database (`.env.testing` with `DB_DATABASE=jamatkom_test`); feature tests use `RefreshDatabase`.

## Re-seeding

`CatalogSeeder` is idempotent (upserts on `slug`). Re-running `php artisan db:seed --class=CatalogSeeder` refreshes catalog content from `index.html` without duplicating rows.

## Deployment notes

- Serve via Nginx + PHP-FPM over HTTPS; set `APP_ENV=production`, `APP_DEBUG=false`.
- Run `php artisan migrate --force`, `npm run build`, `php artisan config:cache route:cache view:cache`.
- Keep secrets in environment variables; never commit `.env`.
- Switch `CACHE_STORE` to `redis` if approaching the 1,000-concurrent-visitor target (SC-009).
