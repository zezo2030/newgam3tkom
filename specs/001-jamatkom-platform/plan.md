# Implementation Plan: Jamatkom Platform — Backend, Dashboard & Website

**Branch**: `001-jamatkom-platform` | **Date**: 2026-05-18 | **Spec**: [spec.md](./spec.md)
**Input**: Feature specification from `/specs/001-jamatkom-platform/spec.md`

## Summary

Turn the static `index.html` prototype of the Arabic quiz platform "جمعتكم" into a working product with three parts — a public website, a backend, and an admin dashboard — all delivered as a **single monolithic Laravel application** on **MySQL**.

Technical approach:

- **Backend**: Laravel 11 (PHP 8.3) with an Eloquent data model, a JSON REST API under `/api`, and Laravel Sanctum for token-based authentication and role authorization.
- **Public website**: Server-rendered Blade pages that reproduce the prototype's visual identity. The prototype's CSS/JS is extracted into versioned assets compiled by Vite; the hard-coded `dynamicRoutes` constant is replaced by data the controllers pass from the database. Interactive play (answering questions, timers, submitting) uses the JSON API.
- **Admin dashboard**: Laravel Filament 3 admin panel mounted at `/admin`, restricted to users with the `admin` role, providing CRUD for paths, categories, games, and questions, plus user, tournament/season management, and an overview with statistics.
- **Migration**: A one-time seeder parses `dynamicRoutes` out of `index.html` and populates the catalog tables so the live site launches with the same six paths.

## Technical Context

**Language/Version**: PHP 8.3, Laravel 11
**Primary Dependencies**: Laravel 11 framework, Laravel Sanctum (API token auth), Filament 3 (admin dashboard), Vite (asset build), Pest/PHPUnit (tests)
**Storage**: MySQL 8.0 (InnoDB, `utf8mb4`)
**Testing**: Pest (on PHPUnit) — feature tests for API contracts and Filament resources, unit tests for scoring/streak services
**Target Platform**: Linux server (Nginx + PHP-FPM); MySQL managed instance; HTTPS required
**Project Type**: Web application — single Laravel monolith serving public site, JSON API, and admin dashboard
**Performance Goals**: Catalog pages usable within 2s for 95% of visits (SC-008); sustain ≥1,000 concurrent visitors (SC-009); leaderboard/profile updated within 5s of a completion (SC-004)
**Constraints**: Arabic-only RTL UI; correct answers never sent to the client before submission (FR-007); rate limiting on sign-in and submit (FR-029); role isolation of admin functions (FR-020, FR-030)
**Scale/Scope**: Thousands of users, tens of thousands of catalog items; ~9 public page types, ~7 dashboard sections, ~25 API endpoints, 8 core entities

## Constitution Check

*GATE: Must pass before Phase 0 research. Re-check after Phase 1 design.*

The project constitution (`.specify/memory/constitution.md`) is an unmodified template — no principles have been ratified, so there are **no enforceable gates**. Constitution Check passes vacuously both pre- and post-design.

Self-imposed guardrails adopted for this feature in lieu of a constitution:

- **Test coverage**: Every API endpoint has a feature test asserting its contract; scoring and streak logic have unit tests.
- **Simplicity**: One Laravel project, no premature service extraction; player-vs-player real-time play is deferred (per spec Assumptions).
- **Security by default**: Correct answers resolved server-side only; RBAC enforced via middleware and Filament access policies.

**Result**: PASS (no violations; Complexity Tracking section omitted).

## Project Structure

### Documentation (this feature)

```text
specs/001-jamatkom-platform/
├── plan.md              # This file
├── research.md          # Phase 0 output
├── data-model.md        # Phase 1 output
├── quickstart.md        # Phase 1 output
├── contracts/           # Phase 1 output
│   └── rest-api.md      # JSON API contract
├── checklists/
│   └── requirements.md
└── tasks.md             # Phase 2 output (/speckit.tasks — not created here)
```

### Source Code (repository root)

A single Laravel application at the repository root. The current `index.html` and `docs/` remain as reference inputs (the seeder and Blade port read from `index.html`).

```text
app/
├── Models/                  # Path, Category, Game, Question, User, UserProgress, Activity, Season
├── Http/
│   ├── Controllers/
│   │   ├── Api/             # RouteController, CategoryController, GameController,
│   │   │                    # SubmissionController, LeaderboardController, ActivityController,
│   │   │                    # AuthController, MeController
│   │   └── Web/             # HomeController, PathController, GamePlayController, etc.
│   ├── Requests/            # Form request validation (signup, submit, etc.)
│   ├── Resources/           # API JSON resources (hide correct answers)
│   └── Middleware/          # EnsureUserIsAdmin, account-enabled check
├── Services/                # ScoringService, StreakService, LeaderboardService, SeedFromPrototype
├── Policies/                # Authorization policies
└── Filament/
    └── Resources/           # PathResource, CategoryResource, GameResource, QuestionResource,
                             # UserResource, SeasonResource + Overview dashboard widgets

database/
├── migrations/              # Schema for the 8 entities + Sanctum tables
├── seeders/                 # CatalogSeeder (parses index.html), AdminUserSeeder
└── factories/               # Model factories for tests

resources/
├── views/                   # Blade: layouts, home, path, category, game, leaderboard, profile, auth
├── css/                     # CSS extracted/decomposed from index.html prototype
└── js/                      # JS for play screen, timers, API calls

routes/
├── web.php                  # Public website routes
└── api.php                  # JSON API routes (/api/*)

tests/
├── Feature/                 # API endpoint + Filament resource tests
└── Unit/                    # ScoringService, StreakService tests

config/, public/             # Standard Laravel
```

**Structure Decision**: Single Laravel monolith (the template's "web application" case, collapsed into one deployable). The public website (Blade), JSON API, and Filament admin panel share one codebase, one database, and one set of Eloquent models — eliminating cross-service contract drift and matching the user's PHP/Laravel/MySQL directive. The three "parts" from the spec are realized as route groups and a Filament panel rather than separate repositories.

## Complexity Tracking

No constitution violations — section intentionally omitted.

## Phase 0 — Research

See [research.md](./research.md). All Technical Context items are resolved; no `NEEDS CLARIFICATION` markers remain. Key decisions: Laravel monolith over separate Node/React stack (honors user directive), Sanctum for auth, Filament for the admin dashboard, and a prototype-parsing seeder for content migration.

## Phase 1 — Design & Contracts

- **Data model**: [data-model.md](./data-model.md) — 8 entities, relationships, validation rules, and the scoring/streak state rules from the spec's Clarifications.
- **API contract**: [contracts/rest-api.md](./contracts/rest-api.md) — public catalog, auth, profile, and admin endpoints, including the rule that `GET` game responses omit correct answers.
- **Quickstart**: [quickstart.md](./quickstart.md) — environment setup, migration, seeding, and how to run.
- **Agent context**: updated via `.specify/scripts/powershell/update-agent-context.ps1 -AgentType claude`.

## Phase 2 — Next Step

Run `/speckit.tasks` to generate `tasks.md` (the dependency-ordered task breakdown). This plan command stops here.
