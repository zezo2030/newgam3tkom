# Feature Specification: Jamatkom Platform — Backend, Dashboard & Website

**Feature Branch**: `001-jamatkom-platform`  
**Created**: 2026-05-18  
**Status**: Draft  
**Input**: User description: "I need to create the backend and the dashboard and website like the website in the index. I will give you the URL and the plan and the docs file. using the PHP and laravel and MySQL."

## Overview

"جمعتكم" (Jamatkom) is an Arabic, right-to-left interactive platform for competitions, challenges, and quizzes. Today the product exists only as a single large static prototype (`index.html`) whose entire catalog is hard-coded as mock data, with no server, no real accounts, and no way to manage content.

This feature turns that prototype into a working product made of three connected parts:

1. **Public website** — the visitor-facing experience, visually equivalent to the prototype, but driven by live data instead of hard-coded values.
2. **Backend** — the data store, business rules, and service layer that holds the catalog, accounts, scoring, and statistics, and serves both the website and the dashboard.
3. **Admin dashboard** — a private management area where the platform team edits all content and oversees users and statistics without touching code.

The catalog is organized into **6 main paths (routes)**: Challenges, Islamic content, Science & Technology, Quizzes/Tests, Family, and Seasons. Each path contains categories, each category contains games/items, and each game can contain questions that award points. The platform also surfaces a leaderboard and a live activity feed.

## Clarifications

### Session 2026-05-18

- Q: How are points awarded when a user replays a game they have already completed? → A: Points awarded only on the user's first completion; replays are allowed but award 0 points.
- Q: How is a user's streak defined and when does it reset? → A: Daily streak — consecutive calendar days on which the user completes at least one game; a day with no completion resets it.
- Q: What is the scope of the leaderboard? → A: A single global all-time leaderboard ranking all users by lifetime total points.
- Q: What question format does the platform support? → A: Single-correct multiple-choice only — every question has 2+ options and exactly one correct answer.
- Q: What happens when a question's time limit expires before the player answers? → A: The question is auto-submitted as unanswered (counts as incorrect, 0 points) and play advances to the next question.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Browse the catalog and play a quiz (Priority: P1)

A visitor opens the website, sees the same six paths as the prototype, navigates into a path, picks a category, opens a game, answers its questions, and immediately sees a score. All content shown is the real catalog served from the backend rather than hard-coded values.

**Why this priority**: This is the core product value — without a browsable catalog and playable games served from live data, nothing else matters. It is the minimum viable slice and proves the website-to-backend connection works.

**Independent Test**: With the catalog seeded into the backend, open the website, navigate Home → a path → a category → a game, answer all questions, and confirm a correct score is calculated and shown. Delivers value as a fully usable (anonymous) quiz experience.

**Acceptance Scenarios**:

1. **Given** the catalog is populated, **When** a visitor opens the home page, **Then** the six paths appear with their names, icons, and brand colors exactly as in the prototype.
2. **Given** a visitor is on a path page, **When** they select a category, **Then** the category's games are listed with their titles, icons, and point values.
3. **Given** a visitor opens a game, **When** the game loads, **Then** its questions and answer options appear but no correct answers are revealed before submission.
4. **Given** a visitor has answered every question in a game, **When** they submit, **Then** the platform returns a score computed from the correct answers and total points earned.
5. **Given** a visitor submits an invalid answer set (unknown or tampered questions), **When** they submit, **Then** the platform rejects the submission with a clear message and records no score; a submission left incomplete only by timed-out questions is accepted, scoring those questions as incorrect.

---

### User Story 2 - Register, sign in, and keep progress (Priority: P1)

A visitor creates an account, signs in, plays games, and has their points, completed games, and streaks saved to their profile so progress persists across sessions and devices.

**Why this priority**: Persistent accounts and saved progress are essential to a competition platform; points and streaks are meaningless without them. Required for the leaderboard to be real.

**Independent Test**: Register a new account, sign in, play and submit a game, sign out, sign back in, and confirm the earned points, completed game, and streak are still shown on the profile.

**Acceptance Scenarios**:

1. **Given** a new visitor, **When** they register with name, email, and password, **Then** an account is created and they are signed in.
2. **Given** an existing account, **When** the user signs in with correct credentials, **Then** they gain an authenticated session; with wrong credentials the attempt is rejected.
3. **Given** a signed-in user completes a game, **When** the score is submitted, **Then** the result is stored against their account and their total points increase accordingly.
4. **Given** a signed-in user completes at least one game on consecutive calendar days, **When** they finish, **Then** their daily streak count increases; when a full calendar day passes with no completed game the streak resets to zero.
5. **Given** a signed-in user, **When** they open their profile, **Then** they see total points, completed games, and current streaks.
6. **Given** a signed-in user, **When** they sign out, **Then** their session ends and protected actions require signing in again.

---

### User Story 3 - Leaderboard and live activity (Priority: P2)

Any visitor sees a leaderboard ranking users by points and a live activity feed of recent platform events, both reflecting real data.

**Why this priority**: Competitive visibility drives engagement, but the platform is still usable without it, so it ranks below the core play and account loops.

**Independent Test**: With several accounts holding different point totals, open the leaderboard and confirm users are ranked correctly by points; complete a game and confirm a corresponding entry appears in the live activity feed.

**Acceptance Scenarios**:

1. **Given** multiple users with point totals, **When** a visitor opens the leaderboard, **Then** users are listed in descending point order.
2. **Given** users earn points over time, **When** the leaderboard is viewed again, **Then** rankings reflect the updated totals.
3. **Given** recent platform activity, **When** a visitor views the live activity feed, **Then** the most recent events are shown newest-first.

---

### User Story 4 - Manage catalog content from the dashboard (Priority: P2)

An administrator signs in to the dashboard and creates, edits, and deletes paths, categories, games, and questions, and the changes appear on the public website without any code change.

**Why this priority**: The dashboard removes the need to edit code to change content, which is the main operational goal — but the public site can launch with seeded content first, so it ranks after the core public experience.

**Independent Test**: Sign in to the dashboard as an administrator, add a new category to a path with a new game and questions, then open the public website and confirm the new content is visible and playable.

**Acceptance Scenarios**:

1. **Given** an administrator, **When** they sign in to the dashboard with a non-admin or anonymous identity, **Then** access is denied.
2. **Given** an administrator in the dashboard, **When** they create or edit a path, category, game, or question with valid fields, **Then** the change is saved and reflected on the public website.
3. **Given** an administrator deletes a path or category that contains child items, **When** they confirm the deletion, **Then** the system warns about dependent items and only proceeds after explicit confirmation.
4. **Given** an administrator submits a form with missing or invalid fields, **When** they save, **Then** the dashboard shows inline validation errors and does not save.
5. **Given** an administrator on the dashboard overview, **When** the page loads, **Then** key statistics (user count, games played, points awarded) and recent activity are shown.

---

### User Story 5 - Oversee users, tournaments, and seasons (Priority: P3)

An administrator reviews the user list, inspects individual progress, manages roles and account status, and creates tournaments and seasons with start/end dates and status.

**Why this priority**: Useful operational and engagement controls, but the platform is fully functional for visitors and content managers without them, so they come last.

**Independent Test**: In the dashboard, search the user list, open a user to view their points and progress, change their role or disable them, then create a season with start and end dates and confirm it is listed.

**Acceptance Scenarios**:

1. **Given** an administrator, **When** they open user management, **Then** they can search the user list and view any user's points, progress, and streaks.
2. **Given** an administrator views a user, **When** they grant or remove the admin role or disable the account, **Then** the change takes effect on that user's next access.
3. **Given** an administrator, **When** they create a tournament or season with name, start date, end date, and status, **Then** it is saved and appears in the tournaments/seasons list.
4. **Given** a disabled account, **When** that user attempts to sign in, **Then** access is refused with a clear message.

---

### Edge Cases

- A visitor opens a path, category, or game that does not exist or was deleted → a clear "not found" state is shown instead of an error.
- A game has no questions yet → the game is shown as unavailable to play rather than producing a zero-question quiz.
- A user submits the same completed game again → the replay is recorded as a new attempt but awards 0 points, leaving the user's total points unchanged.
- Two requests submit the same game for the same user at nearly the same time → points are counted only once per valid attempt.
- A client tampers with submitted answers or sends answers for questions not in the game → the submission is rejected and no score is recorded.
- An administrator deletes a path while a visitor is mid-game in one of its games → the in-progress game can still be completed or fails gracefully without data corruption.
- Repeated failed sign-in attempts → attempts are rate-limited to resist brute-force guessing.
- The leaderboard or activity feed is requested while empty → an empty state is shown rather than an error.

## Requirements *(mandatory)*

### Functional Requirements

**Catalog & public experience**

- **FR-001**: The platform MUST store and serve a catalog of six top-level paths, each with name, identifying slug, icon/emoji, brand colors, title, intro text, "popular" highlights, and participation steps.
- **FR-002**: The platform MUST organize categories under paths, each category with icon, name, color gradient, badge, and a participant count label.
- **FR-003**: The platform MUST organize games/items under categories, each game with title, icon, point value, and type (quiz, timed, player-vs-player, tournament).
- **FR-004**: The platform MUST store questions under games, each as a single-correct multiple-choice question with question text, two or more answer options, exactly one correct option, point value, and time limit.
- **FR-005**: The public website MUST present the home page and all path, category, and game pages with the same visual identity (Arabic, RTL, fonts, colors, layout) as the existing prototype.
- **FR-006**: The platform MUST serve all catalog content to the website from live stored data, not hard-coded values.
- **FR-007**: When a game is opened, the platform MUST NOT expose correct answers to the client before the player submits.
- **FR-008**: The platform MUST accept a player's submitted answers for a game, compute the score and points earned by comparing against stored correct answers, and return the result.
- **FR-009**: The platform MUST reject submissions that reference unknown questions or are otherwise invalid, returning a clear error and recording no score.
- **FR-009a**: When a question's time limit expires before the player answers, the platform MUST treat that question as unanswered (incorrect, 0 points) and advance play to the next question; a game submission may therefore include unanswered timed-out questions.

**Accounts & progress**

- **FR-010**: Visitors MUST be able to register an account with name, email, and password.
- **FR-011**: The platform MUST allow registered users to sign in and sign out, maintaining an authenticated session between requests.
- **FR-012**: The platform MUST store passwords only in a securely hashed form and never return them.
- **FR-013**: The platform MUST record each completed game attempt against the signed-in user, including score, completion time, and streak count.
- **FR-014**: The platform MUST maintain each user's total points as the sum of points earned across attempts; points for a given game MUST be awarded only on that user's first completion of the game, and any replay MUST be recorded as an attempt that awards 0 points.
- **FR-015**: The platform MUST maintain a daily streak per user: the streak increases when the user completes at least one game on a calendar day consecutive to the previous counted day, and resets to zero when a calendar day passes with no completed game.
- **FR-016**: Users MUST be able to view their own profile showing total points, completed games, and current streaks.
- **FR-017**: The platform MUST support a user role of either player or administrator.

**Leaderboard & activity**

- **FR-018**: The platform MUST provide a single global all-time leaderboard ranking all users by lifetime total points in descending order; seasonal or segmented leaderboards are out of scope for the initial release.
- **FR-019**: The platform MUST record platform events (e.g., game completions) and provide a live activity feed of the most recent events, newest first.

**Admin dashboard**

- **FR-020**: The dashboard MUST be accessible only to authenticated users with the administrator role; all others MUST be denied.
- **FR-021**: Administrators MUST be able to create, view, edit, and delete paths, categories, games, and questions.
- **FR-022**: The dashboard MUST require explicit confirmation before deletions and MUST warn when a deletion affects dependent child items.
- **FR-023**: The dashboard MUST validate all input forms and show inline error messages without saving invalid data.
- **FR-024**: The dashboard MUST provide an overview page showing key statistics (total users, games played, points awarded) and recent activity.
- **FR-025**: Administrators MUST be able to list and search users and view any user's points, progress, and streaks.
- **FR-026**: Administrators MUST be able to change a user's role and enable or disable a user account; disabled users MUST be refused sign-in.
- **FR-027**: Administrators MUST be able to create and manage tournaments and seasons, each with name, start date, end date, and status.
- **FR-028**: Changes saved in the dashboard MUST be reflected on the public website without any code change or redeployment.

**Cross-cutting**

- **FR-029**: The platform MUST validate all incoming data and rate-limit sensitive actions, in particular sign-in and game submission, to resist abuse.
- **FR-030**: The platform MUST keep administrative capabilities inaccessible to non-administrator users at every entry point.
- **FR-031**: The platform MUST be seeded, on initial setup, with the full existing catalog content currently embedded in the prototype, so the live site launches with the same six paths and their categories and games.

### Key Entities *(include if feature involves data)*

- **Path (Route)**: A top-level theme of the platform (one of the six). Has slug, label, icon/emoji, brand colors, title, intro, popular highlights, participation steps. Contains categories.
- **Category**: A grouping within a path. Has icon, name, color gradient, badge, participant count label. Belongs to a path; contains games.
- **Game**: A playable item within a category. Has title, icon, point value, type (quiz, timed, player-vs-player, tournament). Belongs to a category; contains questions.
- **Question**: A single-correct multiple-choice question within a game. Has text, two or more answer options, exactly one correct option, point value, and time limit. Belongs to a game.
- **User**: A platform account. Has name, email, hashed password, avatar, total points, role (player or administrator), and enabled/disabled status.
- **User Progress**: A record of one user's completed game attempt. Has the user, the game, score, completion time, and streak count.
- **Activity**: A recorded platform event. Has the related user, an event type, a reference to the related item, and a timestamp.
- **Tournament / Season**: A time-bound competitive period. Has name, start date, end date, and status. In the initial release tournaments/seasons are managed as content and are not tied to a separate leaderboard.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: 100% of the six paths and all their categories and games from the existing prototype are available and browsable on the live website after initial setup.
- **SC-002**: A visitor can go from the home page to completing a game and seeing a score in under 3 minutes without assistance.
- **SC-003**: A new visitor can register, sign in, and reach their profile in under 2 minutes.
- **SC-004**: After a user completes a game, their updated points and progress are visible on their profile and reflected in the leaderboard within 5 seconds.
- **SC-005**: An administrator can add a new category with a game and questions, and see it live on the public website, in under 5 minutes and with zero code changes.
- **SC-006**: 0 occurrences of correct answers being visible to players before submission.
- **SC-007**: 0 occurrences of non-administrator users gaining access to dashboard or administrative functions during access testing.
- **SC-008**: Catalog pages (home, path, category, game) load and become usable within 2 seconds for 95% of visits under expected load.
- **SC-009**: The platform sustains at least 1,000 concurrent visitors browsing and playing without functional degradation.
- **SC-010**: 95% of game submissions return a correct, consistent score, with no double-counting of points across concurrent or repeated submissions.

## Assumptions

- The platform is Arabic-only with right-to-left layout for the initial release; multilingual support is out of scope.
- Anonymous visitors may browse the full catalog and play games, but saving points, progress, streaks, and appearing on the leaderboard requires a registered account.
- Player-vs-player and real-time multiplayer game types are displayed in the catalog but full real-time play is deferred to a later phase; at launch such games behave as standard quizzes or are marked as coming soon.
- Email/password with server-managed sessions is the authentication method; external/social sign-in is out of scope for the initial release.
- The visual reference for the public website is the existing `index.html` prototype, and the full catalog content is migrated from the `dynamicRoutes` data embedded in that prototype via a one-time seed.
- Game points count once per user: only a user's first completion of a game awards points (see Clarifications); replays remain allowed for practice but award 0 points.
- Hosting provides HTTPS, environment-based secret management, and a managed relational database.
- The dashboard is a private application or area separate from the public website and is not linked from public navigation.
- A single administrator role governs all dashboard capabilities for the initial release; finer-grained roles (e.g., content-only editor) are a possible later addition.
- Expected initial scale is on the order of thousands of users and tens of thousands of catalog items; the design should not preclude growth beyond that.
