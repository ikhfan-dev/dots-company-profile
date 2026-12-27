# Design Direction — PT. Digital Otentikasi Teknologi Semesta (DOTS)

> Baseline direction derived from `public/logo.svg` and DOTS's B2B parking, ANPR, biometric access, and IoT systems catalog.

## Design Read
Reading this as: B2B enterprise hardware/software company profile for property managers, building operators, and systems integrators, in a crisp technical-editorial language rooted in the DOTS logo, dial `ENERGY 2 / RHYTHM 3 / MOTION 1`.

- **ENERGY 2 (Balanced):** Authoritative B2B technical presence without neon theatrics or sterile emptiness.
- **RHYTHM 3 (Varied):** Asymmetric hero, hairline-ruled pillar list, flagship-plus-ledger capability grid, interactive tabbed workflow, case study split, 4-stage horizontal infrastructure pipeline, pausable partner strip, and asymmetric contact split.
- **MOTION 1 (Calm):** Subtle hover/focus state transitions, tab panel switching, and a single pausable partner strip with an explicit Pause/Play button and `prefers-reduced-motion` support.

## Palette (Extracted from `public/logo.svg`, WCAG AA Verified)
Core brand colors from `public/logo.svg`: **DOTS Navy (`#00007F`)** and **Signal Red (`#FE0200` -> WCAG-tuned `#B91C1C` on light / `#FCA5A5` on dark)**.

| Token | Light Mode (Default) | Dark Mode | Purpose |
|---|---|---|---|
| `--bg-canvas` | `#F8FAFC` | `#0B1120` | Primary page canvas; lets `#00007F` logo read crisply on light default |
| `--bg-surface` | `#FFFFFF` | `#111827` | Elevated content surfaces (forms, active panels, flagship cards) |
| `--bg-subtle` | `#F1F5F9` | `#1E293B` | Secondary structural bands and resting control surfaces |
| `--text-primary` | `#0F172A` (17.06:1) | `#F8FAFC` (18.00:1) | Headings and primary copy |
| `--text-secondary` | `#334155` (9.90:1) | `#CBD5E1` (12.68:1) | Body paragraphs |
| `--text-muted` | `#475569` (7.24:1) | `#94A3B8` (7.34:1) | Supporting metadata and captions |
| `--brand-primary` | `#00007F` (15.36:1) | `#93C5FD` (10.44:1) | Brand anchor, primary CTA, active tabs |
| `--accent-signal` | `#B91C1C` (6.18:1) | `#FCA5A5` (9.35:1) | Single deliberate focal accent (section markers, security alert state) |
| `--border-control` | `#64748B` (4.76:1) | `#64748B` (3.73:1) | Inputs and interactive boundaries (>= 3:1 WCAG 1.4.11) |

## Typography
- **Typeface:** `Sora` (weights 400–800) — geometric, high x-height, clear tabular legibility for technical identifiers (ANPR, OCR, EV, IoT) without resorting to decorative monospace headings.
- **Scale:** Fluid/responsive headings (`text-3xl` on mobile scaling to `text-6xl` on desktop); sentence-case section labels instead of wide-tracked uppercase eyebrows.

## Key Decision Rationale (R-31)
- **Light default + Dark toggle:** DOTS's `#00007F` navy logo is nearly invisible on pitch black; light default showcases the brand mark naturally while a working dark toggle serves users who prefer dark mode.
- **Zero neon glow, single glass surface:** Removes generic AI cyan-on-black glow; only the scrolled sticky header uses subtle backdrop blur to separate nav over scrolling content.
- **Flagship + Ledger layout for Capabilities:** Distinguishes the two primary systems (EV ANPR & Biometric Routing) from the six supporting modules instead of eight identical boxed cards.
- **Structured 4-stage pipeline for Dots Thing:** Replaces a second marquee with a readable edge-to-cloud flow that matches how hardware engineers read system diagrams.
- **Pausable Partners strip:** Keeps partner visibility compact while respecting WCAG 2.2.2 (pause control for motion > 5s).
