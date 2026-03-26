# aiswat.ai — Custom WordPress Plugins

Complete source code for every custom plugin currently active on [aiswat.ai](https://aiswat.ai). All plugins are non-destructive — they inject CSS/JS via WordPress hooks or output buffering and do not modify any theme files, Elementor data, or database records.

---

## Plugin Overview

| Folder | Plugin Name | Purpose |
|---|---|---|
| `aiswat-ob-unicode-fix/` | AISWAT Output Buffer Unicode Fix | Converts literal Unicode escape sequences (`u2014`, `u2197`, etc.) to real UTF-8 characters in rendered HTML |
| `aiswat-comprehensive-fix/` | AISWAT Comprehensive Layout & Unicode Fix | Fixes Watch Demo button placement, inline number+title headers, industry card icon+title layout, em dash → comma |
| `aiswat-core-services-fix/` | AISWAT Core Services Fix | Fixes unclosed HTML tags in Core Services section; injects full CSS for the 01/02 two-column service card grid |
| `aiswat-design-enhancement/` | AISWAT Design Enhancement v1 | All 13 design improvements: frosted nav, pill buttons, card hover lift, stat counters, scroll animations, ripple, tilt |
| `aiswat-three-fixes/` | AISWAT Three Fixes | Removes rogue "n" from broken SVG polygon tag; adds animated icons to Deep Dive cards 2.1/2.2/2.3; fixes Agentic Gap orbital animation on iOS Safari |

---

## How to Install / Update a Plugin

1. Edit the `.php` file inside the plugin folder.
2. ZIP the folder: `zip -r plugin-folder-name.zip plugin-folder-name/`
3. In WordPress Admin → **Plugins → Add Plugin → Upload Plugin** → choose the ZIP → **Install Now → Replace current with uploaded → Activate**.

---

## Plugin Details

### 1. `aiswat-ob-unicode-fix`

Uses `ob_start()` at `init` priority 1 to intercept the full rendered HTML and replace all known literal Unicode escape sequences with their correct UTF-8 characters. Also applies a specific em dash → comma replacement in the 1.1 card description.

**To add a new Unicode fix:** add an entry to the `$replacements` array:
```php
'uXXXX' => "\xHH\xHH\xHH",  // UTF-8 hex bytes for the character
```

---

### 2. `aiswat-comprehensive-fix`

Output-buffer plugin (priority 1 on `template_redirect`) that:
- Moves Watch Demo `<a>` buttons outside their parent `<p>` tags using `preg_replace`
- Injects CSS to display industry card icons and names on the same line
- Injects CSS to display deep-dive card numbers and titles on the same line
- Handles em dash → comma in four different encoding variants (HTML entity, named entity, raw UTF-8, literal escape)

---

### 3. `aiswat-core-services-fix`

Output-buffer plugin (priority 2) that injects CSS for the Core Services section grid layout. The CSS defines:
- `.services-grid` — 2-column CSS Grid, collapses to 1 column below 900px
- `.service-card` — card container with hover border/shadow
- `.service-lane-tag`, `.service-num`, `.service-title`, `.service-desc` — typography
- `.service-badge`, `.service-items`, `.service-cta` — badges, bullet list, CTA link

---

### 4. `aiswat-design-enhancement`

Uses `wp_enqueue_scripts` to attach inline CSS and JS. The 13 improvements are:

| # | Feature | How to modify |
|---|---|---|
| 1 | Frosted-glass nav | Edit `rgba(6,8,15,0.82)` background or `blur(20px)` in `.scrolled` |
| 2 | Pill buttons | Edit `border-radius: 980px` or gradient colours |
| 3 | Card hover lift | Edit `translateY(-6px)` in `.industry-card:hover` |
| 4 | Gradient stat numbers | Edit `linear-gradient` in `.stat-value` |
| 5 | Eyebrow labels | Edit `border-left` colour or `letter-spacing` |
| 6 | Platform marquee | Edit `30s` duration in `.tech-stack-inner` animation |
| 7 | Animated CTA underline | Edit `height: 1.5px` or `transition: width 0.3s` |
| 8 | Keyboard focus states | Edit `outline: 2px solid #00d4ff` |
| 9 | Scroll-to-top button | Edit gradient colours |
| 10 | Scroll fade-in | Edit `threshold: 0.12` in IntersectionObserver |
| 11 | Stat counter | Edit `var duration = 1800` (milliseconds) |
| 12 | Card 3D tilt | Edit `rotateX/Y` multiplier (currently `6`) |
| 13 | Button ripple | Edit `rgba(255,255,255,0.18)` ripple colour |

---

### 5. `aiswat-three-fixes`

Output-buffer plugin (priority 3) with three independent fixes:

**Fix 1 — Rogue "n":** `str_replace("<polygo\n points=", "<polygon points=", $html)` — patches a line-break inside an SVG tag that rendered as a stray text character.

**Fix 2 — Deep Dive icons:** Injects inline SVG icons before each `.dd-num` div for cards 2.1, 2.2, 2.3. To change an icon, replace the `<path>` or `<ellipse>` elements inside `$icon_21`, `$icon_22`, or `$icon_23`. To change animation speed, edit the `animation` duration values in the injected `<style>` block.

**Fix 3 — Mobile orbital:** Adds a `@media (max-width: 1024px)` CSS block that switches `.ag-ring-*-group` elements from `transform-origin: 210px 210px` (absolute SVG units) to `transform-box: fill-box; transform-origin: 50% 50%` (percentage-based, works on iOS Safari). A JS fallback forces a repaint on load and resize.

---

## Brand Colours

| Token | Hex | Usage |
|---|---|---|
| Teal | `#00d4ff` | Primary accent, gradient start |
| Purple | `#7c3aed` | Secondary accent, gradient end |
| Blue | `#3b82f6` | Service card numbers, bullets |
| Cyan | `#06b6d4` | Badges, CTA links |
| Muted | `#94a3b8` | Body text, descriptions |

---

## Responsive Breakpoints

| Breakpoint | Applies to |
|---|---|
| `max-width: 1024px` | Orbital animation mobile fix |
| `max-width: 900px` | Core Services grid → single column |
| `max-width: 768px` | Card padding, font sizes, stats grid → 2 columns |
| `max-width: 480px` | Stats grid → single column |

---

*All changes are fully reversible by deactivating the relevant plugin.*
