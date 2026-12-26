# Donut Design — Full-Site Design System Audit

**Branch:** `audit/home-foundation-2026-12-26`  
**Status:** Site-wide design-system migration is in progress. The current LocalWP preview is older than the latest source and must not be treated as final. Do not merge the PR yet.

## Scope and implementation principles

- Tailwind CSS v4 is the utility foundation; `assets/src/css/components.css` owns reusable component appearance and interaction states.
- `--dd-*` semantic tokens are the source of truth for color, surfaces, typography roles, focus, borders and elevation.
- Templates compose shared components with Tailwind utilities. Page CSS is reserved for unique composition, image geometry, canvas/particles, 3D and scroll choreography.
- Content-bearing elements remain in normal flow. Text cards use content-driven height; absolute positioning is reserved for decoration.
- Persian/Arabic RTL and English LTR share the same component dimensions and hierarchy, with direction-aware type metrics and logical spacing.

## Completed in the current implementation pass

### Foundations and shared components
- Tailwind v4 semantic theme tokens for canvas/surfaces, text, muted text, borders, brand accent, focus and elevation.
- Responsive type scale: display, heading 1/2/3, body, small and caption.
- Shared components: buttons and size variants, icon buttons, filters, cards, surfaces, glass cards, badges, section headings, copy/meta, text links, fields, labels, choice cards, accordions, prose, footer links, navigation links, language switcher, alerts, card media/links and gallery media triggers.
- RTL line-height rules are centralized on shared type and control roles.
- Homepage uses the same semantic token contract with an immersive local dark/light palette; system-light preference is handled in CSS, and legacy aliases remain only for artwork/animation compatibility.

### Templates and interactions
- Header: shared container, nav-link states, language switcher, theme toggle state/labels, Escape-to-close mobile navigation and a visible mobile/tablet project CTA.
- Footer: shared CTA/button/type/link/icon roles; inline style block removed; particle donut remains as unique artwork.
- Home: hero CTA returned to normal flow to prevent overlap; project cards now grow with content; shared filters/cards/buttons/type roles remain in place; custom canvas and Double Diamond choreography are retained as artwork.
- About and Insights: shared containers, typography, cards and CTAs; inline style blocks removed; studio copy reflects an independent core studio with collaborators brought in as needed.
- Contact and Start a Project: shared fields, labels, buttons, surfaces and alert states; wizard steps now expose group/heading relationships, hide inactive steps from assistive technology, manage focus, validate explicitly and respect reduced motion.
- Project archive: shared filters with `aria-pressed`, explicit button types, cards, headings and empty state.
- Service archive: shared card/media/type primitives and content-driven cards.
- Project/service detail: shared prose, headings, accordions, card media and related cards; project gallery has keyboard focus treatment and a modal lightbox with focus trap, Escape/backdrop close and focus restoration.
- Journal archive, article detail, generic page, search and 404: shared containers, cards, prose, fields, type and link primitives.
- Retired unused legacy homepage/About hero systems, old manifesto/accordion rules, duplicated language heading rules and conflicting high-specificity homepage button/focus/heading resets.
- A previous broad CSS cleanup had removed a large responsive section. The complete responsive stylesheet was restored from the immediately preceding safe commit before the final targeted cleanup; remaining responsive rules were retained and consolidated.

## Latest source measurements

Measured from the current branch source during this pass:

| File | Lines | `!important` | Inline style blocks | Inline style attributes |
|---|---:|---:|---:|---:|
| `assets/src/css/main.css` | 1,633 | 7 | 0 | 0 |
| `assets/src/css/pages/home/home.css` | 745 | 7 | 0 | 0 |
| `assets/src/css/components.css` | 562 | 1 | 0 | 0 |
| `footer.php` | 523 | 0 | 0 | 0 |
| `page-about.php` | 190 | 0 | 0 | 0 |
| `page-insights.php` | 98 | 0 | 0 | 0 |
| `front-page.php` | 810 | 0 | 0 | 1 |

The single inline style attribute in `front-page.php` carries a per-card CSS custom property used for the stacked-card animation order; it is not a visual-style override. Remaining `!important` rules are limited to hidden/honeypot behavior and reduced-motion/animation safeguards.

## Remaining work before completion

### P0 — Engineering validation
- Run the Vite production build against the latest branch head.
- Run PHP lint for every theme PHP file.
- Review GitHub Actions results for the latest source commit, not an earlier commit.
- Run a final static scan for malformed CSS selectors, unused legacy classes, missing button types, unclassed headings outside prose, inline style blocks and duplicate component definitions.

### P0 — Rendered validation
- Verify the current audit branch is copied and built in the isolated LocalWP preview; the active preview currently reflects an earlier copy.
- Inspect actual rendered pages at 320, 360, 390, 430, 768, 1024, 1280, 1440, 1920 and 2560 CSS pixels.
- Verify light, dark, system-light and system-dark on Home and internal pages.
- Verify no overlap, clipping, horizontal overflow, text truncation, button collision, broken grid or clipped focus ring.
- Test long Persian/English labels, empty/populated archives, missing images, form error/success, filters, menu open/close, gallery lightbox and reduced motion.
- Confirm the LocalWP preview in the actual browser. Source/DOM inspection alone is not pixel-level visual verification.

## Current validation status

- A prior CI run passed Vite build and PHP lint, but it predates the latest component, theme, navigation and wizard changes.
- CI must be checked again for the latest branch head before this pass can be called engineering-validated.
- Rendered LocalWP visual verification remains outstanding. No claim of pixel-level or browser-visual verification is made.
- PR remains draft/open and must not be merged until engineering and rendered validation both pass.

## Acceptance criteria

- One shared source of truth for common controls, type roles, containers, spacing, surfaces and interaction states.
- No page-local button, field, filter, heading, card, alert or accordion system competes with the shared component layer.
- No fixed heights or absolute positioning for content-bearing elements.
- No overlap or clipping across languages, themes and required viewport widths.
- Build, PHP lint, static accessibility checks and rendered LocalWP review all pass.
- The PR is merged only after the above conditions are met.
