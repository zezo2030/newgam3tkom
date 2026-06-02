---
name: جمعتكم (Jamatkom)
description: Arabic, RTL quiz and challenge platform where families gather to play and compete.
colors:
  majlis-coral: "#ef3e6d"
  saffron-amber: "#ff9d4d"
  play-purple: "#6f35ff"
  electric-blue: "#1877ff"
  sky-cyan: "#14c8ff"
  festive-pink: "#ff3e7f"
  sunray-gold: "#ffd13b"
  mint-green: "#19c76f"
  ink-navy: "#10173d"
  slate-muted: "#66708c"
  mist-bg: "#f8f9ff"
  hairline: "#e7ebf6"
  deep-majlis: "#05082d"
  surface-white: "#ffffff"
typography:
  display:
    fontFamily: "Tajawal, system-ui, sans-serif"
    fontSize: "clamp(2rem, 5vw, 2.875rem)"
    fontWeight: 900
    lineHeight: 1.15
    letterSpacing: "-0.04em"
  headline:
    fontFamily: "Tajawal, system-ui, sans-serif"
    fontSize: "1.75rem"
    fontWeight: 900
    lineHeight: 1.2
    letterSpacing: "-0.025em"
  title:
    fontFamily: "Tajawal, system-ui, sans-serif"
    fontSize: "1.4375rem"
    fontWeight: 900
    lineHeight: 1.2
    letterSpacing: "-0.015em"
  body:
    fontFamily: "Tajawal, system-ui, sans-serif"
    fontSize: "0.9375rem"
    fontWeight: 700
    lineHeight: 1.6
    letterSpacing: "normal"
  label:
    fontFamily: "Tajawal, system-ui, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 800
    lineHeight: 1.2
    letterSpacing: "0.01em"
rounded:
  sm: "14px"
  md: "18px"
  lg: "24px"
  xl: "30px"
  pill: "999px"
spacing:
  xs: "8px"
  sm: "12px"
  md: "16px"
  lg: "22px"
  xl: "26px"
components:
  button-primary:
    backgroundColor: "{colors.majlis-coral}"
    textColor: "{colors.surface-white}"
    rounded: "{rounded.sm}"
    padding: "0 22px"
    height: "46px"
    typography: "{typography.label}"
  button-primary-hover:
    backgroundColor: "{colors.majlis-coral}"
    textColor: "{colors.surface-white}"
    rounded: "{rounded.sm}"
  button-ghost:
    backgroundColor: "{colors.surface-white}"
    textColor: "{colors.ink-navy}"
    rounded: "{rounded.sm}"
    padding: "0 22px"
    height: "46px"
  card:
    backgroundColor: "{colors.surface-white}"
    textColor: "{colors.ink-navy}"
    rounded: "{rounded.lg}"
    padding: "22px"
  input:
    backgroundColor: "{colors.mist-bg}"
    textColor: "{colors.ink-navy}"
    rounded: "{rounded.sm}"
    padding: "0 16px"
    height: "48px"
  chip:
    backgroundColor: "{colors.mist-bg}"
    textColor: "{colors.ink-navy}"
    rounded: "{rounded.pill}"
    padding: "6px 12px"
    typography: "{typography.label}"
---

# Design System: جمعتكم (Jamatkom)

## 1. Overview

**Creative North Star: "The Majlis Arcade"**

جمعتكم looks like the warmth of a family majlis lit by the bright pop of an arcade. The room is generous and inviting (soft mist-white surfaces, roomy rounded corners, plain readable Arabic), and the play happens in vivid, saturated bursts (gradient action buttons, colorful path tiles, gold scoreboards). The two halves hold each other in check: the calm canvas keeps the color from becoming noise, and the color keeps the calm from becoming corporate. This is a place where a grandparent and a child sit at the same screen, and neither feels it was built for the other.

The system is built right-to-left and Arabic-first; RTL is the native layout, never a retrofit. Type is set in Tajawal at heavy weights almost everywhere, which gives the interface a confident, friendly density: text feels spoken aloud, not whispered. Surfaces are flat at rest and come alive on touch, so the screen reads as orderly until you reach for it, then it lifts, presses, and celebrates. The signature is **Majlis Coral**, a warm saffron-to-rose that carries the brand and every primary action; the older quiz-purple steps back into the supporting cast of path colors.

It explicitly rejects four things, carried from the product's strategic line. It is **not corporate or enterprise SaaS**: no navy-and-gray dashboards, no sterile chrome, no business solemnity. It is **not childish or babyish**: no cartoon mascots, no toy-store palettes, no juvenile rounding for its own sake. It is **not a casino**: despite points and leaderboards, there is no neon-on-black, no slot-machine flash, no predatory shine. And it is **not cluttered**: liveliness is rationed and given room to breathe.

**Key Characteristics:**
- RTL Arabic-first, Tajawal set in heavy weights (700-900) as the default voice.
- A calm mist-white canvas that lets rationed, saturated color do the talking.
- Majlis Coral signature (saffron-amber to coral-rose) on brand and primary actions.
- Flat at rest, tactile on touch: depth from gradient fills, generous radii, and press motion, not resting shadows.
- Festive without flash: celebration is warm and social, never casino-bright.

## 2. Colors

A warm, saturated, family-festive palette held over a cool, almost-white canvas, so a lot of color can appear without the screen ever feeling loud.

### Primary
- **Majlis Coral** (#ef3e6d): The brand signature and every primary call to action ("ابدأ", "انضم", "إرسال"). Used as a warm saffron-to-rose gradient (saffron-amber #ff9d4d into coral-rose #ef3e6d) on action surfaces; the solid coral end is the value that carries white text, so any flat coral fill or text-on-white use takes the #ef3e6d end, never the amber. Warmth is the point: this is the lamp in the majlis, not a button in a console.

### Secondary
- **Saffron Amber** (#ff9d4d): The warm head of the signature gradient and a standalone accent for festive, generous moments (rewards, seasonal flourishes). Decorative only; never carries white text on its own (insufficient contrast).
- **Sunray Gold** (#ffd13b): Scores, coins, ranks, achievement. The currency color. Reserved for points and winning, so its appearance always means "you earned something."

### Tertiary (the path spectrum)
The seven themed paths each own a gradient identity; this rainbow is deliberate and lives almost entirely on the path/category tiles, not in general chrome.
- **Play Purple** (#6f35ff) and **Festive Pink** (#ff3e7f): games, tests, energetic categories.
- **Electric Blue** (#1877ff) and **Sky Cyan** (#14c8ff): science, seasons, "open" link affordances.
- **Mint Green** (#19c76f): Islamic and family paths, success and "correct" feedback.

### Neutral
- **Ink Navy** (#10173d): Primary text. Near-black but tinted toward the brand's cool, never pure #000.
- **Slate Muted** (#66708c): Secondary text, descriptions, meta, timestamps.
- **Mist Background** (#f8f9ff): The page canvas, layered with faint radial gold/cyan/purple glows at the corners. Never flat #fff for the page.
- **Hairline** (#e7ebf6): Borders, dividers, card outlines. The quiet line that does the separating now that shadows are gone.
- **Surface White** (#ffffff): Card and panel fills, sitting just above the mist canvas.
- **Deep Majlis** (#05082d into #171056): The dark jewel surface for "stage" moments (live tournaments, featured cards, the night side of the arcade). Used sparingly, always with white text and a warm glow within.

### Named Rules
**The Earned-Gold Rule.** Sunray Gold (#ffd13b) means points, rank, or reward. Never use it as decoration or a generic highlight; if gold appears, the user earned something.

**The Rationed-Rainbow Rule.** The full path spectrum lives on path and category tiles. Outside those tiles, a screen commits to Majlis Coral plus neutrals and at most one supporting hue. The rainbow is a feature of the catalog, not a license for every surface.

## 3. Typography

**Display / Body / Label Font:** Tajawal (with system-ui, sans-serif fallback). A single Arabic family carries the entire system.

**Character:** Tajawal is a clean, geometric Arabic sans with excellent legibility across ages and screen sizes. Set heavy and tight, it reads as warm and confident rather than technical; it is the voice of someone who is glad you showed up.

### Hierarchy
- **Display** (900, clamp 2rem-2.875rem, line-height 1.15, letter-spacing -0.04em): Landing and path-world hero titles ("استكشف عالم العلوم"). The only place type gets truly large.
- **Headline** (900, 1.75rem / 28px, -0.025em): Section titles and featured card titles ("مسارات المنصة", CTA headings).
- **Title** (900, 1.4375rem / 23px): Path card names, profile name, score values, panel headings.
- **Body** (700, 0.9375rem / 15px, line-height 1.6): Descriptions and paragraph copy. Cap measure at 65-75ch; most copy here runs much shorter.
- **Label** (800, 0.75rem / 12px): Pills, tags, stat captions, meta, button text. The workhorse of the chrome.

### Named Rules
**The Heavy-Hand Rule.** UI chrome is never set below 700. Headings, names, buttons, and stats are 900 (black); supporting copy is 700-800. Light and regular weights are not part of this system; thin Arabic type would read as timid, and timid is off-brand.

**The Tight-Crown Rule.** Large headings (Title and up) carry negative letter-spacing (-0.015em to -0.04em, growing with size). Big Tajawal tightens up to feel crafted, not stretched.

## 4. Elevation

Flat by default. Surfaces rest on the mist canvas separated by a single hairline border (#e7ebf6) and the white-vs-mist tonal step, not by ambient shadow. Depth is a response to interaction, not a resting state: this keeps the busy, colorful catalog calm and legible until the user reaches in. The two exceptions are deliberate and rare: the **Deep Majlis** dark "stage" surfaces (live tournaments, hero cards) read as a different plane by color, and elements actively in motion (a card being hovered, a button being pressed) earn a temporary lift.

### Shadow Vocabulary (interaction only)
- **Hover lift** (`transform: translateY(-4px to -6px)` plus a soft `0 18px 40px rgba(24,32,90,.12)`): Appears only on hover/focus of an interactive card or tile, then settles back. The shadow exists to explain the motion, not to decorate the rest state.
- **Press settle** (`transform: translateY(-2px)`): The active/pressed state of buttons and cards. Confirms the tap.
- **Stage glow** (`radial-gradient` warmth inside Deep Majlis surfaces): Internal, atmospheric light on dark stage cards, not an outer drop shadow.

### Named Rules
**The Flat-At-Rest Rule.** A surface sitting still casts no shadow. If you see a resting drop shadow on a card, remove it and let the hairline and tonal step do the work. Shadows are earned by hover, focus, or press.

## 5. Components

### Buttons
- **Shape:** Friendly rounded rectangles (14px radius; small variant 12px). Pills (999px) are reserved for tags and status chips, not actions.
- **Primary:** Majlis Coral gradient fill (saffron-amber to coral-rose), white text, 900 weight, height 46px, padding 0 22px. The hero action of any screen.
- **Hover / Focus:** Lift via `translateY(-2px)`; the gradient deepens slightly. Focus-visible shows a coral-tinted ring (`0 0 0 4px rgba(239,62,109,.18)`), never a removed outline.
- **Ghost:** White fill, 1px hairline border, ink-navy text. The calm secondary.
- **White / Glass:** White-on-color and translucent white (on dark stage surfaces) for actions sitting over imagery or Deep Majlis panels.

### Chips & Tags
- **Style:** Pill shaped (999px). Soft mist-blue fill (#eef5ff) with ink text for category/preview tags; translucent white (`rgba(255,255,255,.14)`) with a hairline of `rgba(255,255,255,.18)` for tags riding on colored path tiles.
- **State:** Status pills (LIVE, "متصل الآن") use solid, saturated fills (coral or pink) with white text and read as small badges, not actions.

### Cards / Containers
- **Corner Style:** Generous (24px standard; 26-30px for path and feature cards).
- **Background:** Surface White over the mist canvas. Path and "world" cards use full-bleed gradient or image backgrounds with a dark legibility overlay.
- **Shadow Strategy:** None at rest (see Elevation). Hover lifts path/category tiles with a soft shadow that explains the motion.
- **Border:** 1px hairline (#e7ebf6) on white cards. Colored cards use a faint inner `rgba(255,255,255,.14)` edge for a crafted inset.
- **Internal Padding:** 22-26px on standard cards; tighter (11-14px) on list rows (activity, leaderboard).

### Inputs / Fields
- **Style:** Full height 48px, 14px radius, faint mist fill (#fbfcff), 1px hairline border. Labels above the field in 900 weight, 13px.
- **Focus:** Border shifts to the signature and a 4px coral-tinted ring appears (`0 0 0 4px rgba(239,62,109,.10)`); the fill brightens to pure white. Outline is never simply removed.
- **Error:** Message in festive-rose (#d61f53), 800 weight, below the field. Error alerts use a full tinted box (rose fill, rose border), never a side stripe.

### Navigation
- **Style:** Sticky top bar, white at 94% with a light blur, rounded bottom corners. Nav items are pill-shaped text links in 900 weight, 15px.
- **States:** Default ink-navy; hover tints the pill with a faint lilac fill; active carries a 2px tinted border and a soft tinted gradient fill. Mobile collapses the nav and hides the side hero rails.

### Signature Component: Path / World Tiles
The catalog's heart. Each themed path is a tall (260px+), heavily rounded (26px) tile carrying its own gradient identity, a glass icon badge, a category pill, a clamped three-line description, and a white "استكشف" action with a small gradient arrow chip. On hover the whole tile lifts and brightens. This is where the Rationed-Rainbow lives; it is the one place the full spectrum is not just allowed but expected.

## 6. Do's and Don'ts

### Do:
- **Do** build RTL-first. `dir="rtl"`, logical properties, and Arabic copy are the native state, never an afterthought.
- **Do** set UI chrome in Tajawal at 700-900. Headings, names, buttons, and stats are 900; supporting copy is 700-800 (The Heavy-Hand Rule).
- **Do** make Majlis Coral (#ef3e6d, saffron-to-rose gradient) the single signature for brand and primary actions. One clear "yes" per screen.
- **Do** keep surfaces flat at rest and reserve depth for hover, focus, and press (The Flat-At-Rest Rule).
- **Do** reserve Sunray Gold (#ffd13b) for points, rank, and reward (The Earned-Gold Rule).
- **Do** confine the full path spectrum to path and category tiles; commit other screens to coral plus neutrals and at most one supporting hue (The Rationed-Rainbow Rule).
- **Do** give comfortably large tap targets (44px+), strong text contrast, and honor `prefers-reduced-motion` on every celebratory animation. A grandparent and a child must both succeed.

### Don't:
- **Don't** drift toward corporate or enterprise SaaS: no navy-and-gray dashboards, sterile chrome, or business solemnity. This is play, not work.
- **Don't** go childish or babyish: no cartoon mascots, toy-store palettes, or juvenile styling. "Smart" is the guardrail on "fun."
- **Don't** borrow casino or gambling cues: no neon-on-black, slot-machine flash, or predatory shine, despite the points and leaderboards.
- **Don't** clutter or overstimulate: do not stack gradients, emoji, and competing elements on one surface. Liveliness is rationed and given room.
- **Don't** restore resting drop shadows on cards. If a still surface needs separation, use the hairline border and the white-vs-mist tonal step.
- **Don't** use a colored `border-left`/`border-right` stripe (>1px) as an accent on cards, rows, or alerts. Use full borders, tinted fills, or leading rank/icon instead.
- **Don't** use gradient-filled text (`background-clip: text`). Emphasis comes from weight and size, and color from solid fills.
- **Don't** set Arabic UI text below 700 weight; thin Tajawal reads as timid and breaks the voice.
