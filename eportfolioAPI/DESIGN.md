---
name: Kryss ePortfolio
description: A working ledger of shipped work — dark showcase, daylight workbench, one signal indigo.
colors:
  primary: "oklch(51.1% 0.262 276.966)"
  primary-strong: "oklch(45.7% 0.24 277.023)"
  primary-soft: "oklch(67.3% 0.182 276.935)"
  primary-wash: "oklch(96.2% 0.018 272.314)"
  obsidian: "oklch(13% 0.028 261.692)"
  graphite: "oklch(21% 0.034 264.665)"
  slate-surface: "oklch(27.8% 0.033 256.848)"
  ash-border: "oklch(37.3% 0.034 259.733)"
  ash-muted: "oklch(55.1% 0.027 264.364)"
  ash-faint: "oklch(70.7% 0.022 261.325)"
  paper: "#ffffff"
  mist: "oklch(96.7% 0.003 264.542)"
  success: "oklch(59.6% 0.145 163.225)"
  warning: "oklch(76.9% 0.188 70.08)"
  danger: "oklch(57.7% 0.245 27.325)"
  info: "oklch(58.8% 0.158 241.966)"
typography:
  display:
    fontFamily: "Instrument Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "3.75rem"
    fontWeight: 700
    lineHeight: "1.25"
    letterSpacing: "-0.025em"
  headline:
    fontFamily: "Instrument Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.875rem"
    fontWeight: 700
    lineHeight: "2.25rem"
    letterSpacing: "-0.025em"
  title:
    fontFamily: "Instrument Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 600
    lineHeight: "1.75rem"
    letterSpacing: "0em"
  body:
    fontFamily: "Instrument Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: "1.25rem"
    letterSpacing: "0em"
  lead:
    fontFamily: "Instrument Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 400
    lineHeight: "1.75rem"
    letterSpacing: "0em"
  label:
    fontFamily: "Instrument Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 500
    lineHeight: "1rem"
    letterSpacing: "0.05em"
rounded:
  sm: "0.25rem"
  md: "0.375rem"
  lg: "0.5rem"
  xl: "0.75rem"
  xxl: "1rem"
  full: "9999px"
spacing:
  "1": "0.25rem"
  "2": "0.5rem"
  "3": "0.75rem"
  "4": "1rem"
  "5": "1.25rem"
  "6": "1.5rem"
  "12": "3rem"
  "24": "6rem"
components:
  button-primary:
    backgroundColor: "{colors.primary}"
    textColor: "{colors.paper}"
    rounded: "{rounded.lg}"
    padding: "0 1rem"
    height: "36px"
  button-primary-hover:
    backgroundColor: "{colors.primary-strong}"
    textColor: "{colors.paper}"
    rounded: "{rounded.lg}"
    padding: "0 1rem"
    height: "36px"
  button-outline:
    backgroundColor: "transparent"
    textColor: "{colors.ash-muted}"
    rounded: "{rounded.lg}"
    padding: "0 0.75rem"
    height: "36px"
  input:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.graphite}"
    rounded: "{rounded.lg}"
    padding: "0.5rem 0.75rem"
  nav-item:
    backgroundColor: "transparent"
    textColor: "{colors.ash-muted}"
    rounded: "{rounded.lg}"
    padding: "0.5rem 0.75rem"
  nav-item-active:
    backgroundColor: "{colors.primary-wash}"
    textColor: "{colors.primary-strong}"
    rounded: "{rounded.lg}"
    padding: "0.5rem 0.75rem"
  card:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.graphite}"
    rounded: "{rounded.xl}"
    padding: "1rem"
  pill:
    backgroundColor: "transparent"
    textColor: "{colors.ash-muted}"
    rounded: "{rounded.full}"
    padding: "0 0.5rem"
    height: "20px"
---

# Design System: Kryss ePortfolio

## Overview

**Creative North Star: "The Working Ledger"**

This is a record of work kept by one person, shown to the world. Every number is real, every project
links to something you can open, and every status says exactly what it is — built, in progress,
degraded. The ledger idea governs structure: tabular figures, hairline rules, one accent doing the
pointing, no decorative claim the content cannot back. It is an honest instrument panel, not a
brochure.

The confidence is in the surface, not the copy. The public landing page runs dark and full-height,
lets the hero own a whole viewport, and gives project cards room to breathe; the admin runs as a
daylight workbench — light theme by default, optional dark — where density and speed matter more
than drama. Those two registers share one palette and one geometry, so the owner never feels he is
editing a different product than the one visitors see.

Restraint is the ambition. There is a single accent hue (Signal Indigo), a single typeface
(Instrument Sans), and depth comes from borders and tonal steps rather than shadows. What changes
between registers is not the language but the exposure: the landing is allowed a bold, showcase
hero; the admin is allowed only precision.

**Key Characteristics:**
- Dark showcase (obsidian/graphite) for the public page; light workbench (paper/mist) for the admin.
- One accent: Signal Indigo. Semantic colours (emerald, amber, red, sky) appear only on status.
- Hairline borders and tonal layering; flat at rest, shadows only on overlays.
- Dense, tabular data at 0.875rem body size with `tabular-nums` on every figure.
- `0.5rem` radius on controls, `0.75rem` on cards and panels, `1rem` on the landing project card.

## Colors

A near-monochrome system with one committed indigo accent and four strictly functional status hues.

### Primary
- **Signal Indigo** (`oklch(51.1% 0.262 276.966)`): the only accent. Primary buttons in the admin,
  the "View projects" CTA on the landing, active nav text, sort indicators, chart bars. It marks the
  one action or state that matters on a screen.
- **Signal Indigo Deep** (`oklch(45.7% 0.24 277.023)`): hover and pressed state of primary indigo.
- **Signal Indigo Light** (`oklch(67.3% 0.182 276.935)`): indigo on dark surfaces — the landing hero
  highlight, "Live demo" links, the logo dot on obsidian. Use this instead of Signal Indigo anywhere
  the background is graphite or darker.
- **Signal Wash** (`oklch(96.2% 0.018 272.314)`): selected sidebar rows and tinted file-picker
  buttons in light mode.

### Neutral
- **Obsidian** (`oklch(13% 0.028 261.692)`): the landing page background and the admin background in
  dark mode. The stage the work sits on.
- **Graphite** (`oklch(21% 0.034 264.665)`): dark-mode panels, sidebar, header, and — in light mode —
  the strongest body text. One token, two roles, split by register.
- **Slate Surface** (`oklch(27.8% 0.033 256.848)`): raised input backgrounds in dark forms
  (`dark:bg-gray-700`), and the chip/technology tag fill on the landing.
- **Ash Border** (`oklch(37.3% 0.034 259.733)`): borders that must read on dark — landing secondary
  button outline, dark-mode input strokes.
- **Ash Muted** (`oklch(55.1% 0.027 264.364)`): secondary text, table headers, timestamps, labels.
- **Ash Faint** (`oklch(70.7% 0.022 261.325)`): placeholder text and the dimmest metadata.
- **Paper** (`#ffffff`): light-mode panels, cards, tables, and text on indigo.
- **Mist** (`oklch(96.7% 0.003 264.542)`): light-mode page background behind white panels.

### Status
- **Verdant** (`oklch(59.6% 0.145 163.225)`): built / success toasts.
- **Amber Signal** (`oklch(76.9% 0.188 70.08)`): in-progress status and the degraded-mode banner.
- **Ledger Red** (`oklch(57.7% 0.245 27.325)`): destructive actions and validation errors.
- **Sky Note** (`oklch(58.8% 0.158 241.966)`): the "Featured" attribute, informational only.

### Named Rules
**The One Accent Rule.** Signal Indigo is the only non-semantic hue on any screen. Purple appears
exactly once in the product — inside the project-card thumbnail gradient — and must not spread.
**The Status-only Colour Rule.** Emerald, amber, red and sky never decorate. If a colour is not
describing state, it is Signal Indigo or a neutral.

## Typography

**Display Font:** Instrument Sans (with ui-sans-serif, system-ui, sans-serif)
**Body Font:** Instrument Sans (same stack)
**Label/Mono Font:** none — labels are Instrument Sans at 0.75rem, medium weight, uppercase, tracked

**Character:** One humanist-geometric sans doing every job, which is what makes the system read as a
ledger rather than a magazine: hierarchy comes from size, weight and tracking, never from a second
typeface.

### Hierarchy
- **Display** (700, 3.75rem / 1.25, tracking -0.025em): the landing hero only. Responsive steps
  are 2.25rem below 640px, 3rem from 640px, 3.75rem from 1024px.
- **Headline** (700, 1.875rem / 2.25rem): section titles on the landing ("Projects", "Blog").
- **Title** (600, 1.25rem / 1.75rem): admin page headings and the create/edit form title (which
  steps up to 1.5rem for a top-level form).
- **Body** (400, 0.875rem / 1.25rem): the admin's default size, and landing card descriptions. Hero
  supporting copy uses **Lead** (400, 1.125rem / 1.75rem) capped at 36rem.
- **Label** (500, 0.75rem / 1rem, tracking 0.05em, uppercase): table headers, sidebar section
  headings ("Content", "System"), status pills, metadata rows.

### Named Rules
**The Tabular Figures Rule.** Any figure that could change — counters, priorities, chart values,
dates in a table — carries `font-variant-numeric: tabular-nums`. Numbers must not jump when content
updates.
**The No-Second-Typeface Rule.** Weight and size carry emphasis. Adding a display serif, a
monospace for "technical" flavour, or a mono for code blocks inside prose breaks the register.

## Layout

The landing is a single scrolling column on Obsidian: a fixed 3.5rem nav, full-height hero with its
metrics in a 2-up-to-4-up grid, then Projects, Skills and Blog sections each at 6rem vertical
padding inside a 72rem container with 1.5rem gutters. Project cards are 1-up on mobile, 2-up from
768px. Content sits centre-aligned in the hero and left-aligned everywhere else.

The admin is an application shell: a fixed/sticky 15rem sidebar (off-canvas drawer below 1024px), a
sticky 3.5rem header, and a main column capped at 1400px with 1rem padding, 1.5rem from 640px. Main
content is a 0.25rem-gapped stack of panels; page headers and their primary action sit on one row
that wraps at narrow widths. Forms cap at 42rem. Data tables keep a 720px minimum width inside a
horizontally scrollable container rather than collapsing into cards.

Density is deliberately tight: 1rem panel padding, 0.625rem table cell padding, 2.5rem rows. The
spacing scale is the 0.25rem Tailwind step — 0.5rem within a control group, 0.75rem between stacked
form rows, 1rem inside panels, 1.5rem between page sections.

## Elevation & Depth

Flat by default, and depth is structural rather than optical: surface steps (Obsidian → Graphite →
Slate Surface, or Mist → Paper) plus a hairline border do all the separation work, so a dashboard of
twelve panels still reads as one sheet. Shadows are not a resting state anywhere — they are reserved
for elements that float above the page: the account menu, and modals.

### Shadow Vocabulary
- **Menu lift** (`box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1)`):
  the account dropdown in the admin header — the only place a real shadow appears.
- **Input inset** (`box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05)`): the login card's resting elevation,
  kept from the original because that page has no panels around it to do the separating.

### Named Rules
**The Border-Not-Boxshadow Rule.** Panels separate with a 1px border (`Ash Border` at 30–50% on dark,
gray-200 on light). If a card looks flat, the fix is a tonal step, not a shadow.
**The Overlay-only Shadow Rule.** A shadow means "this floats": menus, modals, and nothing else.

## Shapes

Controls are softly rectangular: `0.5rem` on buttons, inputs, selects and nav rows, so a toolbar of
mixed controls lines up as one machined strip. Panels and stat cards step up to `0.75rem`; the
landing's project card is the only `1rem` shape, because it is the largest single object on the page.
Pills, status badges and the availability dot are fully rounded (`9999px`). Chart bars are
`0.375rem` rounded on top only, with square feet standing on the axis.

Borders are 1px and always hairline — never 2px, never inset. There is no clipping or cut-corner
language, no diagonal shapes, and no nested-radius trickery: one radius per object, consistent across
registers.

## Components

### Buttons
- **Shape:** `0.5rem` radius; every button in a toolbar is exactly 36px tall (`h-9`), so text buttons,
  inputs and selects share one baseline.
- **Primary:** Signal Indigo fill, Paper text, 0.875rem medium, 1rem horizontal padding — "Add
  project", "Sign in", "View projects" (the landing CTA is 1rem vertical / 1.5rem horizontal at
  `0.75rem` radius because it is a larger marketing control).
- **Hover / Focus:** fill drops to Signal Indigo Deep on hover, 150ms colour transition. Focus is a
  2px Signal Indigo ring with a 2px offset (globally, `outline: 2px solid` on `:focus-visible`).
- **Secondary:** transparent fill, 1px `Ash Border` (gray-300 light / gray-600 dark), Ash Muted text,
  fill steps to gray-50 / white-5% on hover. Destructive variants use Ledger Red text and a red-50
  wash, never a red fill.

### Cards / Containers
- **Corner Style:** `0.75rem` panels, `1rem` landing project card.
- **Background:** Paper on Mist (light), Graphite on Obsidian (dark); landing cards sit at 50% graphite
  opacity so the page reads as one continuous surface.
- **Shadow Strategy:** none at rest — see Elevation & Depth.
- **Border:** 1px gray-200 / dark gray-800; hover steps the border one step lighter rather than adding
  a shadow.
- **Internal Padding:** 1rem for dashboard panels, 1.25rem for form sections, 1.5rem for landing
  content blocks.

### Inputs / Fields
- **Style:** full width, 1px gray-300 / dark gray-600 stroke, Paper / Slate Surface fill, `0.5rem`
  radius, 0.875rem text, 0.5rem/0.75rem padding. Labels sit above at 0.875rem medium, with a red
  asterisk for required fields.
- **Focus:** 2px Signal Indigo ring plus an indigo border shift; no glow, no colour fill change.
- **Error / Disabled:** errors are a Ledger Red panel above the form (red-50 wash, red-700 text, red
  text-500 asterisks on the field), not a red field stroke. Disabled controls keep their shape and
  drop to Ash Faint.

### Navigation
- **Landing:** fixed 56px bar, Obsidian at 80% with `backdrop-blur-md` and a 1px bottom hairline; 0.875rem
  links in Ash Muted that turn Paper on hover; the wordmark is 1.125rem bold with a Signal Indigo
  period. The "Admin" link is a small outline button (0.75rem text, 0.5rem radius).
- **Admin:** 15rem sidebar in Paper/Graphite with 0.5rem-radius nav rows at 0.875rem; the active row
  gets Signal Wash with Signal Indigo Deep text (dark: indigo 10% wash with indigo-300 text). Section
  labels are 0.75rem uppercase tracked in Ash Faint. Below 1024px the sidebar becomes an off-canvas
  drawer with a 50% black backdrop, closes on Escape, and is `inert` when hidden.

### Pills (signature)
A 1px tinted border, 10% tonal fill and matching text at 0.75rem medium, fully rounded, each with a
0.375rem leading dot drawn from `currentColor` — so the dot can never disagree with the label colour.
Tones: built/emerald, in-progress/amber, danger/red, featured/sky, neutral/ash. The landing reuses the
same shape at 0.6875rem for "Featured" and "In Progress" over project thumbnails, with a 30% border.

### Status Banner (signature)
The degraded-mode banner is the system's honesty made visible: an amber 1px border, amber-50 wash,
amber-800 text, a warning glyph, and a dismiss control that remembers the dismissal for the session.
Success and error flashes share the geometry in emerald and red. Banners are `0.75rem` radius, 1rem
tall-ish (`p-3`), and always sit at the top of the main column above the page header content.

## Do's and Don'ts

### Do:
- **Do** keep every control in a row at 36px (`h-9`) and every panel at `0.75rem` radius — the
  machined-strip look depends on it.
- **Do** lift secondary text one step in dark mode (Ash Muted on light, Ash Faint on dark) instead of
  leaving it at the light-mode value.
- **Do** use `font-variant-numeric: tabular-nums` on every figure that can change.
- **Do** carry motion as colour/opacity/transform only: 150ms colour transitions, 200ms drawer slide
  with `motion-reduce:transition-none`, and the 0.6s fade-in reserved for landing cards entering the
  viewport.
- **Do** put status in colour plus a word ("Built", "In progress", "Degraded"), never colour alone.

### Don't:
- **Don't** rebuild this as Bootstrap-era admin: no 4px radius as the default everywhere, no beveled
  or gradient-filled buttons, no thick 2px table borders, no zebra-striped grey tables.
- **Don't** add shadows to panels at rest; the border does that job.
- **Don't** introduce a second accent hue for decoration — purple stays inside the project-card
  thumbnail gradient.
- **Don't** use Signal Indigo (`oklch(51.1% 0.262 276.966)`) as text on Obsidian; step to Signal
  Indigo Light so the link remains legible.
- **Don't** add motion that delays reading: no scroll-jacking, no parallax, no entrance animation in
  front of content the visitor came for.
