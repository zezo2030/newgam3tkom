# Phase 0 Research: Jamatkom Platform

**Feature**: 001-jamatkom-platform | **Date**: 2026-05-18

All Technical Context unknowns are resolved below. No `NEEDS CLARIFICATION` markers remain.

## R1 — Overall architecture: monolith vs. separate services

**Decision**: A single Laravel 11 monolith serving the public website, the JSON API, and the admin dashboard.

**Rationale**: The user explicitly directed PHP + Laravel + MySQL. A monolith shares one set of Eloquent models and one database across all three "parts", removing the contract-drift risk the `docs/` plans flagged. It is the simplest deployable that satisfies the spec and the stated scale (thousands of users).

**Alternatives considered**:
- *Node.js/Express + React + PostgreSQL* (the original `docs/` proposal) — rejected: contradicts the user's explicit stack directive.
- *Separate Laravel API repo + separate SPA repo* — rejected: adds CORS, deployment, and versioning overhead with no benefit at this scale.

## R2 — Authentication & authorization

**Decision**: Laravel Sanctum. The public website uses Sanctum's cookie/session guard; programmatic API clients use Sanctum personal-access tokens. Authorization is role-based via a `role` column (`player` | `admin`), enforced by an `EnsureUserIsAdmin` middleware on `/api/admin/*` and by Filament panel access control on `/admin`.

**Rationale**: Sanctum is Laravel's first-party, lightweight auth package covering both same-origin (website, dashboard) and token (API) use cases — matching FR-010..FR-012, FR-017, FR-020, FR-030. Passwords use Laravel's bcrypt hashing (FR-012).

**Alternatives considered**:
- *Laravel Passport (full OAuth2)* — rejected: OAuth2 server is overkill; no third-party API consumers planned.
- *JWT package* — rejected: redundant given Sanctum tokens; the spec assumes server-managed sessions.

## R3 — Admin dashboard implementation

**Decision**: Laravel Filament 3, a panel mounted at `/admin`.

**Rationale**: Filament gives production-ready CRUD (tables with search/sort/pagination, forms with inline validation, delete confirmation modals, dashboard widgets) out of the box, directly satisfying FR-021..FR-026. It supports RTL, so the Arabic-only requirement is met. Access is gated to `admin` users via `User::canAccessPanel()`. This is far faster than hand-building admin Blade pages.

**Alternatives considered**:
- *Hand-built Blade admin* — rejected: re-implements tables, forms, validation UI, and pagination that Filament provides.
- *Laravel Nova* — rejected: paid license; Filament is free and equally capable here.

## R4 — Public website rendering

**Decision**: Server-rendered Blade templates that port the prototype's markup. CSS and JS are extracted from `index.html` into `resources/css` and `resources/js`, decomposed (removing the duplicated `*-fix`/`*-override` blocks the website plan noted), and built with Vite. Catalog data is passed from controllers into Blade; the live play screen (questions, per-question timer, submit) calls the JSON API.

**Rationale**: The user asked for a site "like the website in the index", which is plain HTML/CSS/JS. Blade reproduces that markup faithfully while keeping everything in the PHP/Laravel stack. Server rendering supports the <2s usability target (SC-008) and is simple to cache. The play screen needs client interactivity, so it consumes the API.

**Alternatives considered**:
- *Full JS SPA (React/Vue)* — rejected: introduces a second stack and toolchain against the user's directive; unnecessary for a mostly content-driven site.
- *Keeping one giant HTML file* — rejected: the website plan explicitly calls out its size and unmaintainability.

## R5 — Content migration from the prototype

**Decision**: A `CatalogSeeder` that reads `index.html`, extracts the `dynamicRoutes` JavaScript object, converts it to PHP arrays, and inserts Path/Category/Game (and any embedded Question) rows. Run once at initial setup (FR-031, SC-001).

**Rationale**: `dynamicRoutes` already holds the full catalog (6 paths + categories + games + points). Parsing it programmatically guarantees the live site launches identical to the prototype, with no manual re-entry.

**Approach**: Locate the `dynamicRoutes = {...}` / `[...]` literal in `index.html`, isolate the literal, and decode it (JSON-normalize the JS object, or evaluate it in a small Node helper during the seed build step) into a structure the seeder iterates. Idempotent: keyed upserts on `slug` so re-running does not duplicate rows.

**Alternatives considered**:
- *Manual data entry via the dashboard* — rejected: error-prone for the full catalog and violates the "zero code/manual launch parity" intent of SC-001.

## R6 — Scoring, streaks, and leaderboard logic

**Decision**: Encapsulate in `ScoringService`, `StreakService`, and `LeaderboardService`.
- **Scoring**: On submit, the server compares answers to stored correct options. Points are awarded **only on the user's first completion** of a game; replays create a `UserProgress` row with `points_awarded = 0` (Clarification Q1). A unique consideration on `(user_id, game_id)` for "first completion" is tracked via a `first_completion` boolean / earliest record.
- **Streaks**: `StreakService` maintains a **daily** streak — completing ≥1 game on a calendar day consecutive to `last_activity_date` increments `current_streak`; a skipped day resets it to 1 on next play (Clarification Q2).
- **Leaderboard**: A single global all-time ranking by `users.total_points` desc (Clarification Q3), read from an indexed column and optionally cached.

**Rationale**: Centralizing the spec's clarified business rules in services keeps them unit-testable (the self-imposed test guardrail) and prevents the client-tampering risks in FR-007/FR-029.

**Alternatives considered**:
- *Computing points client-side* — rejected: spec forbids leaking correct answers and trusting the client.
- *Per-season/segmented leaderboards* — rejected: out of scope per Clarification Q3.

## R7 — Question time-limit enforcement

**Decision**: The per-question timer is enforced primarily on the client (countdown UI); when it expires the client auto-submits that question as unanswered. The server treats any question absent from the submission payload, or explicitly marked unanswered, as incorrect (0 points) and still accepts the submission (Clarification Q5, FR-009a). The server validates only that submitted answers reference questions belonging to the game (FR-009).

**Rationale**: Matches Clarification Q5. A submission incomplete *only* because of timeouts is valid; submissions referencing unknown/tampered questions are rejected.

**Alternatives considered**:
- *Strict server-side timing per question* — rejected: requires a stateful per-question session and round-trips; the spec's intent is client-driven timed play with server-side answer verification.

## R8 — Caching, rate limiting, and performance

**Decision**: Laravel's built-in cache (database or Redis driver, configurable) for the leaderboard and live-activity feed; Laravel route middleware `throttle` for rate limiting sign-in and submit endpoints (FR-029). Catalog responses cached with short TTLs and invalidated on dashboard writes (FR-028).

**Rationale**: Meets SC-008/SC-009 without premature infrastructure. Redis is optional, not required, keeping the default deployment simple.

**Alternatives considered**:
- *Mandatory Redis from day one* — rejected: the cache driver is swappable; start with the database driver and upgrade if load demands.

## R9 — Real-time / player-vs-player games

**Decision**: PvP and tournament game *types* are stored and displayed in the catalog, but real-time multiplayer play is **not implemented** in this feature; such games behave as standard quizzes or show a "coming soon" state.

**Rationale**: The spec Assumptions explicitly defer real-time play; it would require WebSockets (Laravel Reverb/Echo) and is out of scope here.

## R10 — Testing strategy

**Decision**: Pest (built on PHPUnit). Feature tests cover each API endpoint against the `contracts/rest-api.md` contract (status codes, payload shape, the no-correct-answers rule) and key Filament resource behaviors; unit tests cover `ScoringService` and `StreakService` edge cases (replay = 0 points, streak reset, concurrent submit). A separate MySQL test database with `RefreshDatabase`.

**Rationale**: Satisfies the self-imposed test guardrail and makes the spec's acceptance scenarios executable.
