# Design — FYPair

A locked design system for FYPair (FSKM · UiTM Jasin FYP Supervisor Recommendation & Progress Monitoring System). Every page redesign reads this file before emitting code. Do not regenerate per page — extend or amend this file when the system needs to grow.

## Genre
playful (soft-modern SaaS workbench)

## Provenance
- **Source mode**: image (user-attached workspace reference)
- **Extraction date**: 2026-12-14
- **Confidence**: Tokens are estimated from source-image colour bands in OKLCH. Fonts are role-based with named candidates from the Hallmark canon (`Plus Jakarta Sans` + `IBM Plex Sans` + `JetBrains Mono`). Rhythm is from a vision pass on the source.
- **Anti-patterns skipped**: No pixel copying, no fake window/search chrome, no loud neon gradients, no mixed icon sets, no animated focus rings or layout-property transitions.

## Macrostructure family
- Marketing / Welcome pages: Split Asymmetric (N9 edge-aligned header + left-biased hero + two-column feature/role layout with soft pastel overview card + Ft2 inline single-line footer)
- Auth pages: Centered Minimal Card (clean top wordmark + subtle ambient wash + elevated `18px` surface card + Ft2 footer)
- App pages: Workbench (N3 lavender-tinted sticky side-rail with floating white active pill + categorized 16px Lucide-style SVG icons + bottom user profile card + workspace topbar + pastel card accents)

## Theme
`studied-DNA (source: image — user-attached workspace reference)`: airy near-white canvas, elevated crisp surfaces, soft lavender-blush ambient rail, charcoal primary CTAs, single royal violet brand accent (`≤ 5%` viewport), plus five harmonized pastel card tints (Sky, Peach, Lavender, Mint, Rose).

- `--color-paper`         `oklch(98.8% 0.004 290)`
- `--color-surface`       `oklch(99.6% 0.002 290)`
- `--color-rail-bg`       `oklch(96.6% 0.012 292)`
- `--color-rail-wash`     `oklch(95.8% 0.020 332)`
- `--color-topbar-wash`   `oklch(96.4% 0.018 334)`
- `--color-paper-2`       `oklch(96.0% 0.009 290)`
- `--color-paper-3`       `oklch(92.8% 0.012 290)`
- `--color-ink`           `oklch(20% 0.018 282)`
- `--color-ink-2`         `oklch(38% 0.015 282)`
- `--color-ink-3`         `oklch(52% 0.013 282)`
- `--color-rule`          `oklch(91.2% 0.010 290)`
- `--color-rule-2`        `oklch(84.5% 0.013 290)`
- `--color-accent`        `oklch(50% 0.19 282)`
- `--color-accent-ink`    `oklch(98.8% 0.004 290)`
- `--color-accent-text`   `oklch(43% 0.18 282)`
- `--color-focus`         `oklch(54% 0.19 282)`

## Typography
- Display: Plus Jakarta Sans, weights 500 / 600 / 700, style normal (roman only — no italic headers)
- Body: IBM Plex Sans, weights 400 / 500 / 600
- Outlier / Mono: JetBrains Mono, weights 400 / 500 / 600 (restricted to `code` and `.rail-sub` / `.auth-masthead .issue`)
- Display tracking: `-0.025em`
- Type scale anchor: `--text-4xl` = `clamp(2rem, 1.5rem + 2.2vw, 3rem)`

## Spacing
4-point named scale (`--space-3xs` = `0.25rem` through `--space-3xl` = `6.5rem`). Values live in `resources/css/tokens.css`. Pages must reference named tokens (`var(--space-md)`), never raw values.

## Motion
- Easings: `--ease-out: cubic-bezier(0.16, 1, 0.3, 1)`, `--ease-in: cubic-bezier(0.7, 0, 0.84, 0)`, `--ease-in-out: cubic-bezier(0.65, 0, 0.35, 1)`
- Reveal pattern: none (composed workbench; instant clarity)
- Interactive transitions: color, background-color, border-color, box-shadow, and transform only; focus rings appear instantly (`0ms`)
- Reduced-motion fallback: opacity-only, ≤ 150ms (spatial transforms disabled)

## Microinteractions stance
- Silent success on in-place updates; inline notices for server-returned feedback
- Instant keyboard focus rings (`outline: 2px solid var(--color-focus); outline-offset: 2px`)
- Tactile 1px press on buttons; soft floating pill elevation on active nav item
- Full 8-state support on interactive controls (default, hover, focus-visible, active, disabled, loading, error, success)

## CTA voice
- Primary CTA: `.btn` and `.btn-accent` — solid deep charcoal (`10px` radius), `--color-accent-ink` text, subtle elevation shadow; `.btn-accent` shifts to royal violet on hover
- Secondary CTA: `.btn-secondary` — crisp `--color-surface` fill with `--color-rule-2` border
- Destructive CTA: `.btn-danger` — crisp `--color-surface` with semantic rose border & text

## Per-page allowances
- Welcome page MAY use generous hero rhythm and asymmetric two-column showcase with a soft lavender overview card.
- App pages MUST NOT use decorative enrichment — pastel card accents, clean tables, progress meters, and timetables carry the page.
- Auth pages: restrained single-column elevated card on airy canvas with subtle top wash.

## What pages MUST share
- The `FYPair` geometric brand box + wordmark (`Plus Jakarta Sans` 700, `air` in `--color-accent`).
- The single royal violet accent (`≤ 5%` of any viewport) and charcoal primary CTA voice.
- The Plus Jakarta Sans + IBM Plex Sans + JetBrains Mono type pairing.
- Soft-modern radii (`10px` controls, `14px` cards, `18px` auth card, pill badges/kickers).
- Consistent tokenized pastel tints (Sky, Peach, Lavender, Mint, Rose) for semantic status and card accents.

## What pages MAY differ on
- Layout composition (lavender-tinted left rail + workspace topbar for authenticated pages vs centered auth card vs asymmetric welcome columns).
- Data presentation (pastel metric/summary cards, scrollable tables, weekly consultation timetable, split message view).

## Exports

### tokens.css
```css
:root {
  --color-paper:        oklch(98.8% 0.004 290);
  --color-surface:      oklch(99.6% 0.002 290);
  --color-rail-bg:      oklch(96.6% 0.012 292);
  --color-rail-wash:    oklch(95.8% 0.020 332);
  --color-topbar-wash:  oklch(96.4% 0.018 334);
  --color-paper-2:      oklch(96.0% 0.009 290);
  --color-paper-3:      oklch(92.8% 0.012 290);
  --color-ink:          oklch(20% 0.018 282);
  --color-ink-2:        oklch(38% 0.015 282);
  --color-ink-3:        oklch(52% 0.013 282);
  --color-rule:         oklch(91.2% 0.010 290);
  --color-rule-2:       oklch(84.5% 0.013 290);
  --color-accent:       oklch(50% 0.19 282);
  --color-accent-ink:   oklch(98.8% 0.004 290);
  --color-accent-text:  oklch(43% 0.18 282);
  --color-focus:        oklch(54% 0.19 282);

  --pastel-sky-bg:          oklch(93.8% 0.034 252);
  --pastel-sky-border:      oklch(86.5% 0.052 252);
  --pastel-sky-ink:         oklch(38% 0.125 255);
  --pastel-peach-bg:        oklch(94.4% 0.038 68);
  --pastel-peach-border:    oklch(87.2% 0.055 68);
  --pastel-peach-ink:       oklch(42% 0.115 58);
  --pastel-lavender-bg:     oklch(93.8% 0.036 292);
  --pastel-lavender-border: oklch(86.5% 0.054 292);
  --pastel-lavender-ink:    oklch(40% 0.145 286);
  --pastel-mint-bg:         oklch(94.5% 0.038 175);
  --pastel-mint-border:     oklch(86.5% 0.055 175);
  --pastel-mint-ink:        oklch(37% 0.105 172);
  --pastel-rose-bg:         oklch(94.2% 0.034 18);
  --pastel-rose-border:     oklch(87.0% 0.052 18);
  --pastel-rose-ink:        oklch(42% 0.14 18);

  --font-display: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
  --font-body:    'IBM Plex Sans', ui-sans-serif, system-ui, sans-serif;
  --font-outlier: 'JetBrains Mono', ui-monospace, 'SFMono-Regular', monospace;

  --space-3xs: 0.25rem;  --space-2xs: 0.5rem;  --space-xs: 0.75rem;
  --space-sm:  1rem;     --space-md:  1.5rem;  --space-lg: 2rem;
  --space-xl:  3rem;     --space-2xl: 4.5rem;  --space-3xl: 6.5rem;

  --text-xs:   0.75rem;
  --text-sm:   0.875rem;
  --text-base: 1rem;
  --text-lg:   1.125rem;
  --text-xl:   1.25rem;
  --text-2xl:  clamp(1.375rem, 1.15rem + 0.9vw, 1.65rem);
  --text-3xl:  clamp(1.65rem, 1.35rem + 1.4vw, 2.15rem);
  --text-4xl:  clamp(2rem, 1.5rem + 2.2vw, 3rem);

  --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
  --ease-in: cubic-bezier(0.7, 0, 0.84, 0);
  --ease-in-out: cubic-bezier(0.65, 0, 0.35, 1);
  --dur-fast: 120ms;
  --dur-base: 200ms;
  --dur-slow: 360ms;

  --radius-xs: 6px;
  --radius-sm: 10px;
  --radius-md: 14px;
  --radius-lg: 18px;
  --radius-pill: 999px;
}
```

### Tailwind v4 `@theme`
```css
@theme {
  --color-paper:       oklch(98.8% 0.004 290);
  --color-surface:     oklch(99.6% 0.002 290);
  --color-paper-2:     oklch(96.0% 0.009 290);
  --color-paper-3:     oklch(92.8% 0.012 290);
  --color-ink:         oklch(20% 0.018 282);
  --color-ink-2:       oklch(38% 0.015 282);
  --color-ink-3:       oklch(52% 0.013 282);
  --color-rule:        oklch(91.2% 0.010 290);
  --color-accent:      oklch(50% 0.19 282);
  --color-accent-ink:  oklch(98.8% 0.004 290);
  --color-accent-text: oklch(43% 0.18 282);
  --font-display:      'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
  --font-body:         'IBM Plex Sans', ui-sans-serif, system-ui, sans-serif;
  --font-outlier:      'JetBrains Mono', ui-monospace, 'SFMono-Regular', monospace;
  --spacing-3xs: 0.25rem;
  --spacing-2xs: 0.5rem;
  --spacing-xs:  0.75rem;
  --spacing-sm:  1rem;
  --spacing-md:  1.5rem;
  --spacing-lg:  2rem;
  --spacing-xl:  3rem;
  --spacing-2xl: 4.5rem;
  --ease-out:    cubic-bezier(0.16, 1, 0.3, 1);
}
```

### DTCG `tokens.json`
```json
{
  "$schema": "https://design-tokens.github.io/community-group/format/",
  "color": {
    "paper":       { "$value": "oklch(98.8% 0.004 290)", "$type": "color" },
    "surface":     { "$value": "oklch(99.6% 0.002 290)", "$type": "color" },
    "paper-2":     { "$value": "oklch(96.0% 0.009 290)", "$type": "color" },
    "paper-3":     { "$value": "oklch(92.8% 0.012 290)", "$type": "color" },
    "rule":        { "$value": "oklch(91.2% 0.010 290)", "$type": "color" },
    "rule-2":      { "$value": "oklch(84.5% 0.013 290)", "$type": "color" },
    "ink":         { "$value": "oklch(20% 0.018 282)",   "$type": "color" },
    "ink-2":       { "$value": "oklch(38% 0.015 282)",   "$type": "color" },
    "ink-3":       { "$value": "oklch(52% 0.013 282)",   "$type": "color" },
    "accent":      { "$value": "oklch(50% 0.19 282)",    "$type": "color" },
    "accent-ink":  { "$value": "oklch(98.8% 0.004 290)", "$type": "color" },
    "focus":       { "$value": "oklch(54% 0.19 282)",    "$type": "color" }
  },
  "font": {
    "display": { "$value": "Plus Jakarta Sans, ui-sans-serif, system-ui, sans-serif", "$type": "fontFamily" },
    "body":    { "$value": "IBM Plex Sans, ui-sans-serif, system-ui, sans-serif", "$type": "fontFamily" },
    "outlier": { "$value": "JetBrains Mono, ui-monospace, SFMono-Regular, monospace", "$type": "fontFamily" }
  },
  "space": {
    "3xs": { "$value": "0.25rem", "$type": "dimension" },
    "2xs": { "$value": "0.5rem",  "$type": "dimension" },
    "xs":  { "$value": "0.75rem", "$type": "dimension" },
    "sm":  { "$value": "1rem",    "$type": "dimension" },
    "md":  { "$value": "1.5rem",  "$type": "dimension" },
    "lg":  { "$value": "2rem",    "$type": "dimension" },
    "xl":  { "$value": "3rem",    "$type": "dimension" },
    "2xl": { "$value": "4.5rem",  "$type": "dimension" }
  }
}
```

### shadcn/ui CSS variables
```css
:root {
  --background:             98.8% 0.004 290;
  --foreground:             20%   0.018 282;
  --card:                   99.6% 0.002 290;
  --card-foreground:        20%   0.018 282;
  --popover:                99.6% 0.002 290;
  --popover-foreground:     20%   0.018 282;
  --primary:                50%   0.19  282;
  --primary-foreground:     98.8% 0.004 290;
  --secondary:              96.0% 0.009 290;
  --secondary-foreground:   38%   0.015 282;
  --muted:                  92.8% 0.012 290;
  --muted-foreground:       52%   0.013 282;
  --accent:                 50%   0.19  282;
  --accent-foreground:      98.8% 0.004 290;
  --destructive:            52%   0.16  20;
  --destructive-foreground: 98.8% 0.004 290;
  --border:                 91.2% 0.010 290;
  --input:                  84.5% 0.013 290;
  --ring:                   54%   0.19  282;
  --radius:                 14px;
}
```
