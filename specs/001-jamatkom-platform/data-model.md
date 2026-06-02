# Phase 1 Data Model: Jamatkom Platform

**Feature**: 001-jamatkom-platform | **Date**: 2026-05-18
**Storage**: MySQL 8.0, InnoDB, `utf8mb4_unicode_ci` (Arabic content)

All tables use a `BIGINT UNSIGNED` auto-increment `id` and `created_at` / `updated_at` timestamps unless noted. Foreign keys are indexed; cascade rules are stated per relationship.

## Entity Relationship Overview

```text
Path 1───* Category 1───* Game 1───* Question
User 1───* UserProgress *───1 Game
User 1───* Activity
Season  (standalone, content-managed)
```

## 1. Path  (`paths`)

Top-level theme of the platform (the six routes). Source: prototype `dynamicRoutes`.

| Field | Type | Constraints |
|-------|------|-------------|
| id | bigint | PK |
| slug | string(80) | unique, not null — stable identifier used in URLs |
| label | string(120) | not null — display name |
| emoji | string(16) | nullable — icon/emoji mark |
| brand_color_a | string(9) | nullable — hex color |
| brand_color_b | string(9) | nullable |
| brand_color_c | string(9) | nullable |
| title | string(200) | nullable — hero title |
| intro | text | nullable — hero intro text |
| popular | json | nullable — array of "popular" highlight strings |
| steps | json | nullable — ordered array of participation-step strings |
| sort_order | int | default 0 — display order |

**Relationships**: has many `Category`.
**Validation**: `slug` lowercase, kebab-case, unique. Colors match `/^#?[0-9A-Fa-f]{3,8}$/` when present.
**Delete rule**: deleting a Path cascades to its Categories (and onward). Dashboard warns about dependents (FR-022).

## 2. Category  (`categories`)

A grouping within a Path.

| Field | Type | Constraints |
|-------|------|-------------|
| id | bigint | PK |
| path_id | bigint | FK → paths.id, on delete cascade, indexed |
| icon | string(16) | nullable |
| name | string(150) | not null |
| color_from | string(9) | nullable — gradient start hex |
| color_to | string(9) | nullable — gradient end hex |
| badge | string(60) | nullable |
| players_label | string(60) | nullable — participant-count display text |
| sort_order | int | default 0 |

**Relationships**: belongs to `Path`; has many `Game`.
**Validation**: `name` required, ≤150 chars; `path_id` must reference an existing Path.
**Delete rule**: cascades to Games.

## 3. Game  (`games`)

A playable item within a Category.

| Field | Type | Constraints |
|-------|------|-------------|
| id | bigint | PK |
| category_id | bigint | FK → categories.id, on delete cascade, indexed |
| title | string(200) | not null |
| icon | string(16) | nullable |
| points | int unsigned | default 0 — nominal point value of the game |
| type | enum | not null — `quiz` \| `timed` \| `pvp` \| `tournament` |
| is_published | boolean | default true — hidden from public site when false |
| sort_order | int | default 0 |

**Relationships**: belongs to `Category`; has many `Question`; has many `UserProgress`.
**Validation**: `title` required; `type` one of the four enum values; `points` ≥ 0.
**Derived state**: a game is *playable* only when `is_published = true` AND it has ≥1 Question (edge case: zero-question game shown as unavailable).
**Delete rule**: cascades to Questions; restrict or set-null on UserProgress is disallowed — see UserProgress delete rule.

## 4. Question  (`questions`)

A single-correct multiple-choice question within a Game (Clarification Q4).

| Field | Type | Constraints |
|-------|------|-------------|
| id | bigint | PK |
| game_id | bigint | FK → games.id, on delete cascade, indexed |
| text | text | not null — question prompt |
| options | json | not null — array of ≥2 option strings |
| correct_index | tinyint unsigned | not null — 0-based index into `options` |
| points | int unsigned | default 0 — points for answering this question correctly |
| time_limit | int unsigned | nullable — seconds; null = untimed |
| sort_order | int | default 0 |

**Relationships**: belongs to `Game`.
**Validation**: `options` is a JSON array of length ≥ 2; `correct_index` ≥ 0 and < `count(options)`; `text` required.
**Security (FR-007)**: `correct_index` MUST NOT be exposed by any public `GET` endpoint — see API contract.

## 5. User  (`users`)

A platform account.

| Field | Type | Constraints |
|-------|------|-------------|
| id | bigint | PK |
| name | string(120) | not null |
| email | string(180) | unique, not null |
| password | string(255) | not null — bcrypt hash; never serialized |
| avatar | string(255) | nullable — URL or path |
| total_points | bigint unsigned | default 0 — denormalized sum of awarded points |
| role | enum | not null, default `player` — `player` \| `admin` |
| is_enabled | boolean | default true — disabled accounts cannot sign in (FR-026) |
| current_streak | int unsigned | default 0 — daily streak count |
| last_activity_date | date | nullable — last calendar day with a completion |
| email_verified_at | timestamp | nullable (Laravel default) |

**Relationships**: has many `UserProgress`; has many `Activity`.
**Validation**: `email` valid + unique; `password` ≥ 8 chars on signup; `role`/`is_enabled` editable only by admins.
**State**: `is_enabled = false` → sign-in refused with a clear message. `role = admin` → may access `/admin` and `/api/admin/*`.

## 6. UserProgress  (`user_progress`)

One record of a user completing a game attempt.

| Field | Type | Constraints |
|-------|------|-------------|
| id | bigint | PK |
| user_id | bigint | FK → users.id, on delete cascade, indexed |
| game_id | bigint | FK → games.id, on delete cascade, indexed |
| score | int unsigned | not null — number of correct answers, or raw score |
| points_awarded | int unsigned | not null, default 0 — points added to the user's total for this attempt |
| is_first_completion | boolean | default false — true only for the user's first completed attempt of this game |
| streak_count | int unsigned | default 0 — user's daily streak at time of completion |
| completed_at | timestamp | not null |

**Relationships**: belongs to `User`; belongs to `Game`.
**Business rules** (Clarification Q1):
- The first completed attempt for a `(user_id, game_id)` pair sets `is_first_completion = true` and `points_awarded = ` earned points.
- Every later attempt sets `is_first_completion = false` and `points_awarded = 0`.
- `users.total_points` is incremented only by `points_awarded` (so replays add 0).
- Concurrency: determining "first completion" uses a transaction + a guard on `(user_id, game_id)` so two near-simultaneous submits cannot both award points (edge case).
**Index**: composite index on `(user_id, game_id)`; index on `completed_at` for the activity feed.

## 7. Activity  (`activities`)

A recorded platform event feeding the live activity feed.

| Field | Type | Constraints |
|-------|------|-------------|
| id | bigint | PK |
| user_id | bigint | FK → users.id, on delete cascade, indexed |
| type | string(40) | not null — e.g. `game_completed` |
| ref_id | bigint | nullable — id of the related entity (e.g. game) |
| ref_label | string(200) | nullable — denormalized label for display |
| created_at | timestamp | not null, indexed (descending reads) |

**Relationships**: belongs to `User`.
**Read pattern**: live feed = most recent N rows ordered by `created_at` desc.

## 8. Season  (`seasons`)

A time-bound competitive period (tournaments and seasons). Content-managed; not tied to a separate leaderboard in this release (Clarification Q3).

| Field | Type | Constraints |
|-------|------|-------------|
| id | bigint | PK |
| name | string(150) | not null |
| starts_at | date | not null |
| ends_at | date | not null |
| status | enum | not null, default `upcoming` — `upcoming` \| `active` \| `ended` |

**Validation**: `ends_at` ≥ `starts_at`; `name` required.

## Supporting tables

- **Sanctum**: `personal_access_tokens` (Laravel Sanctum migration) for API token auth.
- **Cache / sessions / jobs**: standard Laravel tables per the chosen drivers.

## Leaderboard (derived, not a table)

The global all-time leaderboard is a query: `SELECT ... FROM users WHERE is_enabled = 1 ORDER BY total_points DESC LIMIT n`. `total_points` is indexed. Results may be cached (`LeaderboardService`) and the cache invalidated on completion writes (SC-004: visible within 5s).

## Validation summary by requirement

| Requirement | Enforced by |
|-------------|-------------|
| FR-004 (question shape) | Question: `options` length ≥2, `correct_index` in range |
| FR-007 (no answer leak) | `correct_index` excluded from public API resources |
| FR-012 (password hashing) | `password` bcrypt, hidden from serialization |
| FR-014 / Q1 (first-completion points) | UserProgress `is_first_completion`, `points_awarded` |
| FR-015 / Q2 (daily streak) | User `current_streak`, `last_activity_date` |
| FR-018 / Q3 (global leaderboard) | `users.total_points` indexed, single query |
| FR-026 (disable account) | User `is_enabled`, checked at sign-in |
