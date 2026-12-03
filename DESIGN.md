---
name: Accelerate Lab
description: Technical Editorial digital engineering studio design system (Light + Dark OKLCH, Rethink Sans / Golos Text / Fragment Mono)
colors:
  paper: "oklch(98.5% 0.005 225)"
  paper-2: "oklch(95.5% 0.006 225)"
  surface: "oklch(99.5% 0.005 225)"
  ink: "oklch(18% 0.014 225)"
  ink-muted: "oklch(44% 0.012 225)"
  rule: "oklch(88% 0.006 225)"
  rule-strong: "oklch(68% 0.01 225)"
  accent: "oklch(20% 0.015 225)"
  accent-hover: "oklch(28% 0.015 225)"
  accent-ink: "oklch(98.5% 0.005 225)"
  accent-text: "oklch(39% 0.075 178)"
  accent-soft: "oklch(95% 0.014 178)"
  focus: "oklch(40% 0.085 178)"
  whatsapp: "oklch(34% 0.068 158)"
  whatsapp-hover: "oklch(28% 0.068 158)"
  whatsapp-ink: "oklch(98.5% 0.005 158)"
  danger: "oklch(50% 0.18 25)"
typography:
  display:
    fontFamily: "Rethink Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "3.5rem"
    fontWeight: 700
    lineHeight: 1.06
    letterSpacing: "-0.03em"
  headline:
    fontFamily: "Rethink Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "2.25rem"
    fontWeight: 700
    lineHeight: 1.15
    letterSpacing: "-0.02em"
  title:
    fontFamily: "Rethink Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 700
    lineHeight: 1.3
    letterSpacing: "-0.01em"
  body:
    fontFamily: "Golos Text, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.6
    letterSpacing: "0em"
  label:
    fontFamily: "Fragment Mono, ui-monospace, SFMono-Regular, Menlo, monospace"
    fontSize: "0.75rem"
    fontWeight: 400
    lineHeight: 1.4
    letterSpacing: "0.04em"
rounded:
  control: "0.5rem"
  panel: "0.75rem"
components:
  button-primary:
    backgroundColor: "{colors.accent}"
    textColor: "{colors.accent-ink}"
    rounded: "{rounded.control}"
    padding: "12px 20px"
  button-primary-hover:
    backgroundColor: "{colors.accent-hover}"
  button-outline:
    backgroundColor: "transparent"
    textColor: "{colors.ink}"
    rounded: "{rounded.control}"
    padding: "12px 20px"
  button-whatsapp:
    backgroundColor: "transparent"
    textColor: "{colors.whatsapp}"
    rounded: "{rounded.control}"
    padding: "12px 20px"
  input-editorial:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    rounded: "{rounded.control}"
    padding: "12px 16px"
---

# Design System: Accelerate Lab

## Overview

**Creative North Star: "The Technical Engineering Ledger"**

Accelerate Lab (PT Akselerasi Digital Mandiri) communicates senior engineering authority through crisp typographic hierarchy, real production outcomes, and calm spatial pacing rather than SaaS marketing ornament. Light mode renders as tactile off-white paper paired with deep slate-navy ink and restrained Accelerate Teal (hue 172) for primary calls to action and verified data accents; Dark mode maintains the same calm contrast discipline over deep teal-charcoal slate surfaces.

This system explicitly rejects frosted glassmorphism (`backdrop-blur`), neon glowing blobs, cursor-following DOM trailers, animated status pulsing dots (`animate-ping`/`animate-pulse`), decorative uppercase kickers above headings, and cards nested inside cards.

**Key Characteristics:**
- Light-first OKLCH dual-mode token system pairing Monochrome Slate Ink CTAs with Muted Pine-Teal (hue 178) calibrated to WCAG 2.2 AA/AAA contrast in both modes
- Three self-hosted Latin + Latin-ext WOFF2 font families (`Rethink Sans`, `Golos Text`, `Fragment Mono`)
- Single-layer hairline containment (`.surface-panel` and hairline horizontal/vertical rules) with zero nested card stacks
- Generous interactive touch geometry (`min-h-[44px]` across buttons, links, accordions, tabs, and inputs)

## Colors

Neutral white/slate paper canvas paired with Monochrome Deep Slate Ink primary controls, one restrained Muted Pine-Teal semantic text/focus family (hue 178), and a calm forest-emerald WhatsApp action token.

### Primary
- **Monochrome Slate Ink** (`oklch(20% 0.015 225)` light / `oklch(93% 0.006 225)` dark): Primary CTA button fills and active tab pills, paired with `--color-accent-ink` (`oklch(98.5% 0.005 225)` light / `oklch(15% 0.014 225)` dark) for >13:1 contrast.
- **Muted Pine-Teal** (`oklch(39% 0.075 178)` light / `oklch(78% 0.065 178)` dark): Accessible inline link, icon highlight, and hover tint (`--color-accent-soft`) text color.

### Secondary
- **Restrained Forest Emerald** (`oklch(34% 0.068 158)` light / `oklch(72% 0.078 158)` dark): Dedicated understated direct-WhatsApp action controls and floating trigger.

### Neutral
- **Paper** (`oklch(98.5% 0.005 225)` light / `oklch(14.5% 0.012 225)` dark): Primary viewport background.
- **Paper Well** (`oklch(95.5% 0.006 225)` light / `oklch(18.5% 0.013 225)` dark): Alternated section bands and header well backgrounds.
- **Surface** (`oklch(99.5% 0.005 225)` light / `oklch(21% 0.013 225)` dark): Primary content panels, inputs, modals, and drawers.
- **Ink & Muted Ink** (`oklch(18% 0.014 225)` / `oklch(44% 0.012 225)` light; `oklch(94.5% 0.005 225)` / `oklch(74% 0.01 225)` dark): Body copy, headings, and secondary metadata.
- **Hairline Rules** (`oklch(88% 0.006 225)` light / `oklch(29% 0.012 225)` dark): 1px structural borders and dividers.

**The Single-Accent Restraint Rule.** Chromatic Muted Pine-Teal appears strictly on secondary text links, focus rings, and essential status highlights — never as loud full-width button floods or ambient blurred canvas orbs.

## Typography

**Display Font:** Rethink Sans (fallback: `ui-sans-serif, system-ui, sans-serif`)
**Body Font:** Golos Text (fallback: `ui-sans-serif, system-ui, sans-serif`)
**Label/Mono Font:** Fragment Mono (fallback: `ui-monospace, SFMono-Regular, Menlo, monospace`)

**Character:** Geometric clarity for technical headlines (`Rethink Sans`), disciplined legibility across multi-paragraph project narratives and legal specs (`Golos Text`), and crisp tabular figures for client KPIs and dates (`Fragment Mono`).

### Hierarchy
- **Display** (700, `2.25rem`–`3.5rem`, `line-height: 1.06`, `letter-spacing: -0.03em`): Single page `<h1>` hero titles.
- **Headline** (700, `1.875rem`–`2.25rem`, `line-height: 1.15`): Section `<h2>` headings without decorative upstream kickers.
- **Title** (700, `1.125rem`–`1.25rem`): Card, pillar, and FAQ accordion `<h3>` headings.
- **Body** (400–500, `0.9375rem`–`1.125rem`, `line-height: 1.6`, max `65ch`–`68ch`): Long-form copy constrained for comfortable reading tracking.
- **Label** (`0.75rem`, minimum body/label size): Monospaced dates, legal entity names, and form labels — zero micro sizes below `12px`.

## Layout

Single `<main id="main-content">` wrapped inside a `min-h-[100dvh]` flex column layout (`max-w-7xl mx-auto px-4 sm:px-6 lg:px-8`), sticky translucent top navbar (`h-16 md:h-[72px]`), asymmetric 12-column editorial hero fitting cleanly inside `1280x800` desktop first fold, and `1px` top-bordered alternating sections separated on desktop and stacked cleanly on mobile (`390px`) with `overflow-x: clip`.

## Elevation & Depth

Structure relies almost entirely on hairline 1px borders (`--color-rule`) and quiet tonal contrast (`--color-paper` vs `--color-paper-2` vs `--color-surface`) rather than deep elevation shadows. Only floating overlay surfaces (mobile drawer, consultation dialog, floating WhatsApp pill) use restrained structural elevation (`shadow-lg`/`shadow-xl`) and scrims (`bg-black/50 backdrop-blur-xs`).

## Shapes

Two consistent radii across the entire system: `--radius-control` (`0.5rem` / `8px`) for buttons, inputs, badges, and tabs; and `--radius-panel` (`0.75rem` / `12px`) for top-level `.surface-panel` cards and modal dialogs. Borders remain crisp `1px solid var(--color-rule)` upgrading to `--color-rule-strong` or `--color-focus` on hover/focus.

## Components

### Action Controls (`.btn-editorial`)
- **Primary (`.btn-editorial-primary`):** Solid `--color-accent` fill with `--color-accent-ink`, `min-height: 44px`, `12px 20px` padding, transitions background/border/transform cleanly over `140ms`.
- **Outline (`.btn-editorial-outline`):** Transparent canvas, `--color-rule-strong` hairline border, switches to `--color-accent-soft` fill + `--color-accent-text` on hover.
- **WhatsApp (`.btn-editorial-whatsapp`):** Outlined `--color-whatsapp`, fills solid `--color-whatsapp` with `--color-whatsapp-ink` on hover.

### Panels (`.surface-panel`)
- Single-layer container (`--color-surface`, `1px solid var(--color-rule)`, `border-radius: var(--radius-panel)`). Internal subsections divide with horizontal `border-t` / `divide-y` rules or desktop vertical `lg:border-l` dividers rather than inner bordered card boxes.

### Inputs / Fields (`.editorial-input`)
- Minimum `48px` height (`12px 16px` padding), crisp `--color-rule-strong` borders, `--color-focus` focus border, automatic `[aria-invalid="true"]` switching to `--color-danger` paired with inline error descriptions.

### Navigation & Dialogs
- Top sticky header holds concise 5-link primary navigation (`Home`, `Services`, `Case Studies`, `About`, `Contact`), `44x44px` theme switcher, primary `Schedule Consultation` button, and a focus-trapped (`x-trap="isOpen"`) mobile drawer (`aria-expanded`, `Escape` dismissal).
- Consultation dialog exposes `role="dialog"`, `aria-modal="true"`, `x-trap="open"`, and accessible close action (`44x44px`).

## Do's and Don'ts

### Do:
- **Do** keep `PT Akselerasi Digital Mandiri` grounded cleanly in the hero narrative, Trust Signals strip, About manifesto, Contact entity panel, and Footer without invented statistics.
- **Do** resolve all CMS storage assets through `\App\Support\MediaUrl::resolve()` so live production uploads render and missing files never emit broken 403/404 `<img>` tags.
- **Do** constrain readable prose blocks (`#faq-answer-*`, articles, manifesto paragraphs) to `65ch`–`68ch`.
- **Do** transition only explicit color/border/opacity/transform properties (`140ms`–`360ms`) and keep all above-fold hero content immediately visible (`opacity: 1`).

### Don't:
- **Don't** add `transition: all`, Tailwind gradients (`bg-clip-text`), ambient `blur-3xl` glow orbs, `animate-ping`/`animate-pulse` dots, or raw Unicode UI symbols (`✦`, `⚡`, `✓` instead of `<x-app-icon>`).
- **Don't** place tracked uppercase eyebrow/kicker labels (`01 //`, micro `10px` tags) above headings or nest card containers inside `.surface-panel` boxes.
- **Don't** render duplicated `<main>` landmarks inside page views (single `<main id="main-content">` lives in `layout.blade.php`).
- **Don't** re-introduce raw hex literals or uncalibrated light-mode dark contrast slabs inside UI stylesheets.
