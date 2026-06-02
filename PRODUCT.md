# Product

## Register

product

## Users

Arab and Arabic-speaking families, played across generations. A grandparent, a parent, and a child should each find something they enjoy and be able to play side by side. People reach for جمعتكم in shared, social moments (a family gathering, a Ramadan evening, a road trip) and also alone for a quick challenge. Their context is casual and low-commitment: they want to start playing in seconds, feel a small thrill of competition, and have something to talk about afterward.

The core job to be done: have fun together through quizzes and challenges, see how you stack up, and come back for more. Everything from the home page to the play screen serves that loop, so the work is product-register: the design serves the act of playing and competing, not a marketing message.

## Product Purpose

جمعتكم ("your gathering") is an Arabic, RTL quiz and challenge platform. Players browse themed paths (games, challenges, Islamic knowledge, science, tests, family, seasons), play timed multiple-choice quizzes, earn points and streaks, and climb a public leaderboard. Seasonal events (Ramadan, Eid, Hajj, summer) keep the catalog fresh. It runs as a single Laravel monolith: public Blade website, JSON API, and a Filament admin dashboard.

Success looks like families returning regularly, players completing more than one game per visit, and the leaderboard and activity feed feeling alive. The name carries the ethos: the product wins when it brings people together.

## Brand Personality

**Lively, friendly, smart.** The voice is warm and playful but never talks down to anyone. Quizzes are fun without being trivial; competition is exciting without being aggressive. Tone is encouraging and inclusive, in natural Modern Standard Arabic that reads comfortably to a wide age range. Emotional goals: joyful energy on arrival, a small adrenaline beat while playing, pride and belonging when results land. Celebratory, not loud. Clever, not childish.

## Anti-references

- **Corporate / enterprise SaaS.** No sterile dashboards, navy-and-gray palettes, or formal business tone. This is meant to feel like play, not work.
- **Childish / babyish.** No cartoonish, toy-like, or juvenile styling. Adults must take it seriously and play without embarrassment. "Smart" is the guardrail on "fun."
- **Gambling / casino.** No neon-on-black, slot-machine flash, or predatory hooks, despite the points-and-competition mechanics. Points celebrate knowledge and togetherness, never simulate betting.
- **Cluttered / overstimulating.** Lively is not the same as noisy. Resist stacking gradients, emojis, and competing elements all at once. Energy should have breathing room and clear hierarchy.

## Reference Lanes

(User deferred to my judgment; these mark the lane, not pixel-for-pixel targets.)

- **Duolingo** for motivation mechanics rendered warmly: streaks, progress, gentle celebration, mass-consumer polish that never feels corporate.
- **Kahoot!** for group game-show energy: bold colorful answer blocks, the buzz of a shared round, fun-first competition.
- Aim between these two: Duolingo's polish and warmth, Kahoot's social game-show spark, expressed through an Arabic, family-gathering lens rather than either brand's specific look.

## Design Principles

1. **All ages, one table.** Every core surface should be playable by a child and a grandparent in the same sitting. Favor large, obvious targets, plain language, and forgiving interactions over density or cleverness.
2. **Fun that respects intelligence.** Be playful without being babyish. Energy comes from color, motion, and momentum, not from cartoon mascots or juvenile styling. When a choice could read as either lively-smart or toy-like, pick lively-smart.
3. **Celebrate the gathering.** Lean into the جمعة ethos: surface shared moments (leaderboard, live activity, seasonal events) and make winning feel social and warm, never solitary or cutthroat.
4. **Lively but legible.** Energy needs breathing room. Give gradients, color, and emoji a clear hierarchy and real whitespace so the screen reads as inviting, not overstimulating. When in doubt, calm one layer down.
5. **Safe and trustworthy.** Parents should feel this is a wholesome, secure place for the whole family. No dark patterns, no gambling cues, no surprises. Trust is a feature.

## Accessibility & Inclusion

No formal compliance target was set, so apply sensible, generous defaults suited to a multi-generational audience: strong text contrast, comfortably large tap targets, clear Arabic typography at readable sizes, and respect for `prefers-reduced-motion` on any celebratory animation. RTL correctness is non-negotiable. Treat the wide age range, not a WCAG level, as the bar: if an older relative or a young child would struggle, fix it.
