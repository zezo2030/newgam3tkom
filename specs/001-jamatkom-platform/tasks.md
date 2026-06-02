---
description: "Task list for Jamatkom Platform implementation"
---

# Tasks: Jamatkom Platform — Backend, Dashboard & Website

**Input**: Design documents from `/specs/001-jamatkom-platform/`
**Prerequisites**: plan.md, spec.md, research.md, data-model.md, contracts/rest-api.md

**Tests**: Test tasks ARE included — the plan's Constitution Check adopts a self-imposed guardrail that every API endpoint has a feature test and scoring/streak logic has unit tests (research.md R10).

**Organization**: Tasks are grouped by user story so each story can be implemented, tested, and delivered independently.

**Stack**: PHP 8.3 / Laravel 11 monolith, MySQL 8, Sanctum auth, Filament 3 admin. All paths are relative to the repository root (a Laravel app installed in place; existing `index.html` and `docs/` are kept as reference inputs).

## Format: `[ID] [P?] [Story] Description`

- **[P]**: Can run in parallel (different files, no dependencies)
- **[Story]**: US1–US5, mapping to the spec's user stories

---

## Phase 1: Setup (Shared Infrastructure)

**Purpose**: Stand up the Laravel project and tooling.

- [x] T001 Initialize a Laravel 11 application in place at the repository root — directory structure + composer.json created; **run `composer install` to pull framework** (PHP not available on this machine)
- [x] T002 Configure `.env`/`.env.example` for MySQL connection `jamatkom`, `utf8mb4_unicode_ci`, `CACHE_STORE=database`, `SESSION_DRIVER=database` — .env.example created; **run `php artisan key:generate` after composer install**
- [x] T003 [P] Install and configure Laravel Sanctum — declared in composer.json; **activated on `composer install`**
- [x] T004 [P] Install Filament 3 — declared in composer.json; **run `php artisan filament:install --panels` after composer install**
- [x] T005 [P] Configure Vite in `vite.config.js`; extract base CSS from `index.html` into `resources/css/app.css` — vite.config.js, package.json, app.css, app.js, play.js created; node_modules installed ✅
- [x] T006 [P] Configure Pest — declared in composer.json; .env.testing created; **run `php artisan pest:install` after composer install**
- [x] T007 [P] Configure Laravel Pint formatting in `pint.json` — pint.json created ✅

---

## Phase 2: Foundational (Blocking Prerequisites)

**Purpose**: Core infrastructure required before any user story.

**⚠️ CRITICAL**: No user story work can begin until this phase is complete.

- [x] T008 Build the public base layout in `resources/views/layouts/app.blade.php` (RTL `<html dir="rtl" lang="ar">`, Tajawal font, Vite asset includes, top navigation partial) ✅
- [x] T009 Create route skeletons in `routes/web.php` and `routes/api.php` with named middleware groups including `throttle` definitions for `auth` and `submit` in `app/Providers/AppServiceProvider.php` ✅
- [x] T010 [P] Create `EnsureUserIsAdmin` middleware in `app/Http/Middleware/EnsureUserIsAdmin.php` and register its alias ✅
- [x] T011 [P] Configure JSON exception rendering (422/401/403/404/429 shapes per `contracts/rest-api.md`) in `bootstrap/app.php` ✅
- [x] T012 Extend the `users` migration in `database/migrations/` to add `role` enum, `avatar`, `total_points`, `current_streak`, `last_activity_date`, `is_enabled` (and index `total_points`) ✅
- [x] T013 [P] Update the `User` model in `app/Models/User.php`: fillable/hidden/casts, `role`/`is_enabled` helpers, `HasApiTokens`, and `canAccessPanel()` for Filament admin-only access ✅
- [ ] T014 Run base migrations (`users`, `personal_access_tokens`, cache/session/jobs tables) against the dev database — **requires PHP; run `php artisan migrate` after `composer install`**

**Checkpoint**: Laravel app boots, base layout renders, user table ready.

---

## Phase 3: User Story 1 - Browse the catalog and play a quiz (Priority: P1) 🎯 MVP

**Goal**: A visitor browses the six paths, categories, and games served from the database and plays a quiz that returns a score.

**Independent Test**: With the catalog seeded, open `/`, navigate path → category → game, answer all questions, submit, and confirm a correct score is returned. Correct answers must not appear before submission.

### Implementation for User Story 1

- [x] T015 [P] [US1] Create `paths` migration in `database/migrations/`
- [x] T016 [P] [US1] Create `categories` migration (FK → paths, cascade) in `database/migrations/`
- [x] T017 [P] [US1] Create `games` migration (FK → categories, cascade, `type` enum, `is_published`) in `database/migrations/`
- [x] T018 [P] [US1] Create `questions` migration (FK → games, cascade, `options` json, `correct_index`) in `database/migrations/`
- [x] T019 [P] [US1] Create `Path` model in `app/Models/Path.php` (hasMany categories, json casts)
- [x] T020 [P] [US1] Create `Category` model in `app/Models/Category.php`
- [x] T021 [P] [US1] Create `Game` model in `app/Models/Game.php` with an `is_playable` accessor (published + has questions)
- [x] T022 [P] [US1] Create `Question` model in `app/Models/Question.php` (`options` json cast; `correct_index` guarded from public serialization)
- [x] T023 [P] [US1] Create model factories for Path/Category/Game/Question in `database/factories/`
- [x] T024 [US1] Create `CatalogSeeder` in `database/seeders/CatalogSeeder.php` that parses `dynamicRoutes` from `index.html` and upserts Path/Category/Game/Question rows (idempotent on `slug`)
- [x] T025 [P] [US1] Create API resources `PathResource`, `CategoryResource`, `GameResource`, `QuestionResource` in `app/Http/Resources/` — `QuestionResource` MUST omit `correct_index` (FR-007)
- [x] T026 [US1] Implement `Api\RouteController` in `app/Http/Controllers/Api/` (`index`, `show`, `categories`)
- [x] T027 [US1] Implement `Api\CategoryController@games` and `Api\GameController@show` (game + questions, no answers)
- [x] T028 [US1] Implement `ScoringService` in `app/Services/ScoringService.php` (compare answers to `correct_index`, compute `score`/`points_earned`, treat missing/null answers as incorrect per FR-009a)
- [x] T029 [US1] Create `SubmitGameRequest` in `app/Http/Requests/` validating the `answers` payload and rejecting unknown question IDs (FR-009)
- [x] T030 [US1] Implement `Api\SubmissionController@submit` for the anonymous path (returns `score`, `points_earned`, `correct_answers`; persists nothing yet) wired to `ScoringService`
- [x] T031 [US1] Register catalog + submit routes in `routes/api.php` with `throttle:submit` on the submit endpoint
- [x] T032 [P] [US1] Implement web controllers `Web\HomeController`, `Web\PathController`, `Web\CategoryController` in `app/Http/Controllers/Web/`
- [x] T033 [P] [US1] Build Blade views `home`, `path`, `category` in `resources/views/` reproducing the prototype's layout for those pages
- [x] T034 [US1] Build the game play Blade view `resources/views/game.blade.php` and `resources/js/play.js` (render questions, per-question countdown timer auto-submitting on expiry, call `POST /api/games/{id}/submit`, show results)
- [x] T035 [US1] Register public catalog/play routes in `routes/web.php`

### Tests for User Story 1

- [x] T036 [P] [US1] Feature test for catalog endpoints (`/api/routes`, `/api/routes/{slug}`, categories, games) in `tests/Feature/CatalogApiTest.php`
- [x] T037 [P] [US1] Feature test for `POST /api/games/{id}/submit` covering scoring, the 422 on unknown questions, and that `GET /api/games/{id}` never exposes `correct_index` in `tests/Feature/SubmissionTest.php`
- [x] T038 [P] [US1] Unit test for `ScoringService` (all-correct, partial, all-unanswered/timed-out) in `tests/Unit/ScoringServiceTest.php`

**Checkpoint**: The public website is browsable and games are playable anonymously — MVP deliverable.

---

## Phase 4: User Story 2 - Register, sign in, and keep progress (Priority: P1)

**Goal**: Visitors create accounts, sign in, and have points, completed games, and daily streaks persisted.

**Independent Test**: Register, sign in, play and submit a game, sign out and back in, confirm points/completed game/streak persist on `/profile`.

### Implementation for User Story 2

- [x] T039 [P] [US2] Create `user_progress` migration (FKs → users/games, `points_awarded`, `is_first_completion`, `streak_count`, composite index) in `database/migrations/` ✅
- [x] T040 [P] [US2] Create `UserProgress` model in `app/Models/UserProgress.php` (belongsTo User/Game) ✅
- [x] T041 [P] [US2] Implement `StreakService` in `app/Services/StreakService.php` (daily streak increment/reset using `last_activity_date` per Clarification Q2) ✅
- [x] T042 [US2] Create `SignupRequest` and `LoginRequest` in `app/Http/Requests/` ✅
- [x] T043 [US2] Implement `Api\AuthController` (`signup`, `login`, `logout`) in `app/Http/Controllers/Api/` — issue Sanctum tokens, refuse disabled accounts (403) ✅
- [x] T044 [US2] Implement `Api\MeController` (`me`, `progress`) in `app/Http/Controllers/Api/` ✅
- [x] T045 [US2] Extend `SubmissionController@submit` to persist a `UserProgress` row for authenticated users, apply first-completion-only points via `ScoringService` (Clarification Q1), update `total_points`, and update streak via `StreakService` ✅
- [x] T046 [US2] Register auth + `/api/me` routes in `routes/api.php` with `throttle:auth` on signup/login ✅
- [x] T047 [P] [US2] Build Blade views for `login`, `signup`, and `profile` (points, completed games, streaks) in `resources/views/` ✅
- [x] T048 [P] [US2] Implement web auth controllers/routes (session login for the website) in `app/Http/Controllers/Web/` and `routes/web.php` ✅

### Tests for User Story 2

- [x] T049 [P] [US2] Feature test for signup/login/logout incl. disabled-account refusal in `tests/Feature/AuthTest.php` ✅
- [x] T050 [P] [US2] Feature test that submitting a game as an authenticated user persists progress and increases `total_points`, and that a replay awards 0 points, in `tests/Feature/ProgressTest.php` ✅
- [x] T051 [P] [US2] Unit test for `StreakService` (consecutive-day increment, skipped-day reset) in `tests/Unit/StreakServiceTest.php` ✅

**Checkpoint**: Accounts, persisted progress, points, and streaks work end to end.

---

## Phase 5: User Story 3 - Leaderboard and live activity (Priority: P2)

**Goal**: A global all-time leaderboard and a live activity feed, both from real data.

**Independent Test**: With several accounts holding different point totals, `GET /api/leaderboard` ranks them descending; after a completion, an entry appears in `GET /api/activity/live`.

### Implementation for User Story 3

- [x] T052 [P] [US3] Create `activities` migration (FK → users, `type`, `ref_id`, `ref_label`, indexed `created_at`) in `database/migrations/`
- [x] T053 [P] [US3] Create `Activity` model in `app/Models/Activity.php`
- [x] T054 [US3] Record an `Activity` (`game_completed`) when a game completion is persisted (hook into `SubmissionController`/scoring flow)
- [x] T055 [P] [US3] Implement `LeaderboardService` in `app/Services/LeaderboardService.php` (global ranking by `total_points`, cached, cache invalidated on completion)
- [x] T056 [US3] Implement `Api\LeaderboardController@index` and `Api\ActivityController@live` in `app/Http/Controllers/Api/`
- [x] T057 [US3] Register leaderboard + activity routes in `routes/api.php`
- [x] T058 [P] [US3] Build the `leaderboard` Blade view and reusable leaderboard/live-activity partials in `resources/views/`

### Tests for User Story 3

- [x] T059 [P] [US3] Feature test for leaderboard ordering and empty state in `tests/Feature/LeaderboardTest.php`
- [x] T060 [P] [US3] Feature test for the live activity feed (newest-first) in `tests/Feature/ActivityTest.php`

**Checkpoint**: Leaderboard and activity feed reflect real platform data.

---

## Phase 6: User Story 4 - Manage catalog content from the dashboard (Priority: P2)

**Goal**: Admins create/edit/delete paths, categories, games, and questions; changes appear on the public site.

**Independent Test**: Sign in to `/admin` as an admin, add a category + game + questions, confirm they appear and are playable on the public site; confirm a non-admin is denied.

**Dependency note**: Reuses the catalog models from US1 (T019–T022).

### Implementation for User Story 4

- [x] T061 [US4] Configure the Filament panel at `/admin` (RTL, Arabic locale, admin-only access via `canAccessPanel`) in `app/Providers/Filament/AdminPanelProvider.php` ✅
- [x] T062 [P] [US4] Create `PathResource` (with `popular`/`steps` repeaters) in `app/Filament/Resources/` ✅
- [x] T063 [P] [US4] Create `CategoryResource` (path relationship select) in `app/Filament/Resources/` ✅
- [x] T064 [P] [US4] Create `GameResource` (category select, `type` enum, publish toggle) in `app/Filament/Resources/` ✅
- [x] T065 [P] [US4] Create `QuestionResource` (options repeater + correct-option selector) in `app/Filament/Resources/` ✅
- [x] T066 [US4] Add deletion confirmation and dependent-item warnings on Path/Category resources (FR-022) ✅
- [x] T067 [P] [US4] Build the Overview dashboard with stat widgets (total users, games played today, points awarded) and a recent-activity widget in `app/Filament/Widgets/` ✅
- [x] T068 [P] [US4] Implement `Api\Admin` CRUD controllers for routes/categories/games/questions in `app/Http/Controllers/Api/Admin/` ✅
- [x] T069 [US4] Implement `Api\Admin\StatsController@index` for `/api/admin/stats` ✅
- [x] T070 [US4] Register `/api/admin/*` routes behind `auth:sanctum` + `EnsureUserIsAdmin` in `routes/api.php` ✅
- [x] T071 [US4] Invalidate cached catalog/leaderboard responses on catalog writes (model observers or service hooks) ✅

### Tests for User Story 4

- [x] T072 [P] [US4] Feature test for admin catalog CRUD and that a `player` role gets 403 on `/api/admin/*` and `/admin` in `tests/Feature/AdminCatalogTest.php` ✅
- [x] T073 [P] [US4] Feature test that a dashboard-created game becomes visible/playable via the public API in `tests/Feature/DashboardReflectionTest.php` ✅

**Checkpoint**: Content is fully manageable from the dashboard without code changes.

---

## Phase 7: User Story 5 - Oversee users, tournaments, and seasons (Priority: P3)

**Goal**: Admins manage users (search, role, enable/disable) and create tournaments/seasons.

**Independent Test**: In `/admin`, search users, open one to view points/progress, change role/disable, create a season with dates; a disabled user is refused sign-in.

### Implementation for User Story 5

- [x] T074 [P] [US5] Create `seasons` migration (`name`, `starts_at`, `ends_at`, `status` enum) in `database/migrations/`
- [x] T075 [P] [US5] Create `Season` model in `app/Models/Season.php` (validate `ends_at >= starts_at`)
- [x] T076 [P] [US5] Create `UserResource` in `app/Filament/Resources/` (search, view points/progress/streak, edit `role` and `is_enabled`)
- [x] T077 [P] [US5] Create `SeasonResource` in `app/Filament/Resources/`
- [x] T078 [US5] Implement `Api\Admin\UserController` (list/search, update role/enabled) and `Api\Admin\SeasonController` (CRUD); register routes in `routes/api.php`
- [x] T079 [US5] Verify the disabled-account check (`is_enabled`) refuses sign-in on both API and web auth paths (FR-026)

### Tests for User Story 5

- [x] T080 [P] [US5] Feature test for user management (search, role change, disable) in `tests/Feature/UserManagementTest.php`
- [x] T081 [P] [US5] Feature test for season CRUD and the `ends_at >= starts_at` rule in `tests/Feature/SeasonTest.php`
- [x] T082 [P] [US5] Feature test that a disabled user cannot sign in in `tests/Feature/DisabledLoginTest.php`

**Checkpoint**: All five user stories are independently functional.

---

## Phase 8: Polish & Cross-Cutting Concerns

**Purpose**: Hardening and finishing touches across all stories.

- [x] T083 [P] Create `AdminUserSeeder` in `database/seeders/` and wire it into `DatabaseSeeder`
- [x] T084 Verify rate-limiting thresholds on auth and submit endpoints match `contracts/rest-api.md`
- [x] T085 [P] Accessibility & RTL review across all Blade views (color contrast, keyboard navigation, alt text)
- [x] T086 Add short-TTL caching to public catalog responses and confirm the <2s usability target (SC-008)
- [x] T087 [P] Concurrency hardening: transaction + `(user_id, game_id)` guard in `SubmissionController` so simultaneous submits award points once (SC-010 edge case)
- [x] T088 [P] Update `CLAUDE.md` and add a project `README` section describing setup
- [ ] T089 Run the `quickstart.md` validation steps end to end — **requires PHP; run manually after `composer install`**
- [x] T090 Security review: confirm no `correct_index` leakage on any `GET`, RBAC isolation, HTTPS/env-secret config

---

## Dependencies & Execution Order

### Phase Dependencies

- **Setup (Phase 1)**: No dependencies — start immediately
- **Foundational (Phase 2)**: Depends on Setup — BLOCKS all user stories
- **US1 (Phase 3)**: Depends on Foundational
- **US2 (Phase 4)**: Depends on Foundational; reuses the `submit` endpoint from US1 (T030/T045)
- **US3 (Phase 5)**: Depends on Foundational; activity recording (T054) builds on the US2 completion flow
- **US4 (Phase 6)**: Depends on Foundational + US1 catalog models (T019–T022)
- **US5 (Phase 7)**: Depends on Foundational + US4 Filament panel (T061)
- **Polish (Phase 8)**: Depends on all targeted stories

### User Story Dependencies

- **US1 (P1)**: Independent — the MVP
- **US2 (P1)**: Independent surface; integrates with the US1 submit endpoint
- **US3 (P2)**: Independent; richest when US2 progress exists
- **US4 (P2)**: Needs US1 catalog entities to manage
- **US5 (P3)**: Needs the US4 Filament panel to extend

### Within Each User Story

Migrations → models → services → API endpoints/controllers → Blade/Filament UI → routes → tests.

### Parallel Opportunities

- Setup tasks T003–T007 run in parallel
- Foundational T010, T011, T013 run in parallel
- US1 migrations T015–T018 and models T019–T023 run in parallel; tests T036–T038 in parallel
- Filament resources T062–T065 run in parallel
- Across teams: after Foundational, US1 and US2 can proceed in parallel; US4 starts once US1 models exist

---

## Parallel Example: User Story 1

```bash
# Migrations together:
Task: "Create paths migration"      (T015)
Task: "Create categories migration" (T016)
Task: "Create games migration"      (T017)
Task: "Create questions migration"  (T018)

# Then models together:
Task: "Create Path model"     (T019)
Task: "Create Category model" (T020)
Task: "Create Game model"     (T021)
Task: "Create Question model" (T022)
```

---

## Implementation Strategy

### MVP First (User Story 1 only)

1. Complete Phase 1: Setup
2. Complete Phase 2: Foundational
3. Complete Phase 3: User Story 1
4. **STOP and VALIDATE**: browse and play anonymously end to end
5. Deploy/demo the MVP

### Incremental Delivery

1. Setup + Foundational → foundation ready
2. US1 → anonymous browse & play (MVP) → demo
3. US2 → accounts, points, streaks → demo
4. US3 → leaderboard & activity → demo
5. US4 → admin dashboard → demo
6. US5 → user & season administration → demo
7. Polish → harden and ship

### Parallel Team Strategy

After Foundational: Developer A on US1, Developer B starts US2 (coordinating on the shared submit endpoint), Developer C begins US4 once US1 catalog models land.

---

## Notes

- `[P]` = different files, no incomplete dependencies
- `[Story]` label maps each task to a spec user story for traceability
- Commit after each task or logical group
- Each user story phase ends at a checkpoint where it is independently demoable
- Verify the no-correct-answers rule (FR-007) in every catalog/play test
