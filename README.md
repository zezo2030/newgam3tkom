# جمعتكم — Jamatkom Quiz Platform

Arabic quiz platform — public website, JSON API, and admin dashboard as a single Laravel monolith.

## Requirements

- PHP 8.3+ with extensions: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `intl`
- Composer 2.x
- MySQL 8.0
- Node.js 20+ and npm

## Setup

```bash
# 1. Install dependencies
composer install
npm install

# 2. Environment
cp .env.example .env
php artisan key:generate
```

Edit `.env` — set your database credentials:

```ini
DB_CONNECTION=mysql
DB_DATABASE=jamatkom
DB_USERNAME=root
DB_PASSWORD=secret
CACHE_STORE=database
SESSION_DRIVER=database
```

```bash
# 3. Create schema and seed data
php artisan migrate
php artisan db:seed          # seeds catalog from index.html + creates admin user

# 4. Build assets
npm run build                # or: npm run dev

# 5. Run
php artisan serve            # http://localhost:8000
```

## URLs

| URL | Description |
|-----|-------------|
| `http://localhost:8000/` | Public website — browse paths, categories, games, play quizzes |
| `http://localhost:8000/admin` | Filament admin dashboard (sign in as seeded admin) |
| `http://localhost:8000/api/routes` | JSON API root — see `specs/001-jamatkom-platform/contracts/rest-api.md` |

The seeder prints the admin credentials on first run. Set `ADMIN_EMAIL` / `ADMIN_PASSWORD` in `.env` before seeding for production.

## Tests

```bash
php artisan test
```

Tests use a separate database — set `DB_DATABASE=jamatkom_test` in `.env.testing`.

## Key Architecture Decisions

- **Single monolith**: public Blade pages, JSON API (`/api/*`), and Filament admin (`/admin`) share one codebase and database.
- **Sanctum auth**: session cookies for the website, Bearer tokens for API clients.
- **Correct answers server-side only**: `correct_index` is never sent to the client on any `GET` request (FR-007).
- **RTL Arabic UI**: all Blade views use `dir="rtl" lang="ar"` and the Tajawal font.
- **Catalog caching**: public catalog endpoints cache responses for 60s; cache is invalidated on any admin write.
- **Concurrency-safe scoring**: first-completion detection uses a database transaction with `lockForUpdate()`.

## Deployment

```bash
php artisan migrate --force
npm run build
php artisan config:cache route:cache view:cache
```

- Serve via Nginx + PHP-FPM over HTTPS.
- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Keep all secrets in environment variables; never commit `.env`.
- Switch `CACHE_STORE=redis` when approaching 1,000 concurrent visitors.
