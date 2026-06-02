# API Contract: Jamatkom Platform JSON API

**Feature**: 001-jamatkom-platform | **Date**: 2026-05-18
**Base path**: `/api` | **Format**: JSON request/response, `Content-Type: application/json`
**Auth**: Laravel Sanctum. Authenticated requests carry a session cookie (website) or `Authorization: Bearer <token>` (API clients).

## Conventions

- Success: `2xx` with a JSON body. Collections wrap data in `{ "data": [...] }`.
- Validation error: `422` with `{ "message": "...", "errors": { "field": ["..."] } }`.
- Auth required but missing/invalid: `401`. Authenticated but not permitted: `403`. Missing resource: `404`.
- Rate-limited: `429` (applies to sign-in and submit).
- **FR-007 — correct answers are never present in any `GET` response.** A question object exposes `id`, `text`, `options`, `points`, `time_limit` only. `correct_index` is server-side only.

---

## Public catalog endpoints (no auth)

### `GET /api/routes`
List all paths. → `200 { "data": [ Path ] }`
`Path` = `{ id, slug, label, emoji, brand_colors:{a,b,c}, title, intro, popular[], steps[] }`.

### `GET /api/routes/{slug}`
Path details by slug. → `200 { "data": Path }` | `404` if unknown.

### `GET /api/routes/{slug}/categories`
Categories of a path. → `200 { "data": [ Category ] }` | `404` if path unknown.
`Category` = `{ id, icon, name, color_from, color_to, badge, players_label }`.

### `GET /api/categories/{id}/games`
Published games of a category. → `200 { "data": [ Game ] }` | `404` if category unknown.
`Game` = `{ id, title, icon, points, type, is_playable }` (`is_playable` false when the game has 0 questions).

### `GET /api/games/{id}`
Game details **with its questions, correct answers omitted**. → `200 { "data": { ...Game, questions: [ Question ] } }`
`Question` = `{ id, text, options[], points, time_limit }`. → `404` if unknown; a game with 0 questions returns `is_playable: false` and `questions: []`.

### `GET /api/leaderboard`
Global all-time ranking. Optional `?limit` (default 50, max 200).
→ `200 { "data": [ { rank, user_id, name, avatar, total_points } ] }`. Empty → `{ "data": [] }`.

### `GET /api/activity/live`
Most recent platform events, newest first. Optional `?limit` (default 20, max 100).
→ `200 { "data": [ { id, type, user:{id,name,avatar}, ref_label, created_at } ] }`.

---

## Game submission

### `POST /api/games/{id}/submit`  *(rate-limited; auth optional)*
Submit answers for a game; the server scores them.

Request:
```json
{ "answers": [ { "question_id": 12, "selected_index": 2 }, { "question_id": 13, "selected_index": null } ] }
```
- `selected_index: null` (or an omitted question) = unanswered → scored incorrect, 0 points (FR-009a, timed-out questions).
- An `answers` entry whose `question_id` does not belong to game `{id}` → whole request rejected `422` (FR-009).

Response `200`:
```json
{
  "data": {
    "score": 3,
    "total_questions": 5,
    "points_earned": 80,
    "points_awarded": 80,
    "is_first_completion": true,
    "correct_answers": [ { "question_id": 12, "correct_index": 2 } ]
  }
}
```
- `points_earned` = points the answers would yield. `points_awarded` = points actually added to the user's total: equals `points_earned` on the user's first completion, `0` on any replay (Clarification Q1).
- For an authenticated user, a `UserProgress` row is recorded and `total_points` / streak updated. For an anonymous user, the score is returned but nothing is persisted (spec Assumptions).
- `correct_answers` is included **only in the submit response**, after submission — never in `GET`.

Errors: `422` invalid/unknown questions; `429` too many submissions.

---

## Authentication  *(sign-in rate-limited)*

### `POST /api/auth/signup`
Request `{ name, email, password }`. → `201 { "data": { user, token } }` | `422` validation.

### `POST /api/auth/login`
Request `{ email, password }`. → `200 { "data": { user, token } }` | `401` bad credentials | `403` account disabled (FR-026) | `429`.

### `POST /api/auth/logout`  *(auth)*
Invalidates the current session/token. → `204`.

### `GET /api/me`  *(auth)*
Current user. → `200 { "data": { id, name, email, avatar, total_points, current_streak, role } }`.

### `GET /api/me/progress`  *(auth)*
The user's completed games, points, and streak.
→ `200 { "data": { total_points, current_streak, completed: [ { game_id, game_title, score, points_awarded, completed_at } ] } }`.

`user` object never includes `password`. `role` is read-only to the user.

---

## Admin endpoints  *(auth + `role = admin`; non-admins → `403`)*

All under `/api/admin`. CRUD for catalog content (FR-021); changes are immediately reflected on the public site (FR-028).

| Method | Path | Purpose |
|--------|------|---------|
| GET/POST | `/api/admin/routes` | list / create paths |
| PUT/DELETE | `/api/admin/routes/{id}` | update / delete a path (delete cascades; `409`-style warning surfaced in dashboard) |
| GET/POST | `/api/admin/categories` | list / create categories |
| PUT/DELETE | `/api/admin/categories/{id}` | update / delete a category |
| GET/POST | `/api/admin/games` | list / create games |
| PUT/DELETE | `/api/admin/games/{id}` | update / delete a game |
| GET/POST | `/api/admin/questions` | list / create questions (`correct_index` accepted on write) |
| PUT/DELETE | `/api/admin/questions/{id}` | update / delete a question |
| GET | `/api/admin/users` | list/search users (`?q=`) with points & progress |
| PUT | `/api/admin/users/{id}` | change `role` / `is_enabled` |
| GET/POST | `/api/admin/seasons` | list / create tournaments & seasons |
| PUT/DELETE | `/api/admin/seasons/{id}` | update / delete a season |
| GET | `/api/admin/stats` | overview metrics: total users, games played today, points awarded |

Notes:
- Admin write endpoints accept and return `correct_index` for questions (admins author answers); public endpoints never do.
- Deleting a path/category returns a body listing dependent counts so the dashboard can confirm (FR-022).
- All admin entry points enforce `role = admin` at the middleware layer — no admin capability is reachable by a `player` (FR-030).

> The Filament dashboard at `/admin` is the primary admin UI and may operate directly on Eloquent models rather than through these HTTP endpoints; the `/api/admin/*` endpoints are the documented contract for programmatic admin access and for tests.

## Rate limiting (FR-029)

| Endpoint group | Limit (default) |
|----------------|-----------------|
| `POST /api/auth/login`, `POST /api/auth/signup` | 5 / minute / IP |
| `POST /api/games/{id}/submit` | 30 / minute / user-or-IP |
| Other endpoints | 60 / minute (Laravel default `throttle:api`) |
