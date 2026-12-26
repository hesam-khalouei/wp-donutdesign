# Donut Design — Full-Site Design System Audit

**Branch:** audit/home-foundation-2026-12-26  
**Status:** Site-wide migration in progress. Do not treat the current preview as final or merge the PR yet.

## Current implementation progress

The original baseline was a partial homepage migration with separate legacy systems on the other templates. The current branch has moved beyond that baseline and now has a shared component layer applied across the majority of the theme.

### Completed in this implementation pass

- Shared Tailwind v4 tokens for semantic color, type scale, spacing, containers, radii and motion.
- Shared button, icon-button, filter, card, surface, badge, heading, copy, meta, text-link, field, accordion, prose, form-label, choice-card and footer-link primitives.
- Header: shared container, theme icon button and CTA.
- Footer: shared container, CTA button and type roles, footer navigation links, icon button, semantic surface colors; removed the inline footer style block and consolidated duplicate particle-art layout rules.
- About: rebuilt on shared layout/type/card/button primitives; removed inline CSS and corrected the studio description to an independent core studio that brings in specialists as required.
- Insights: rebuilt as a shared editorial grid with a featured lead article, cards, empty state and shared CTA; removed inline CSS.
- Contact and Start a Project: shared containers, buttons, fields, labels and choice-card states; project wizard retains only its stepper/visibility orchestration.
- Project archive: shared filters, aria-pressed synchronization, cards, headings and empty state.
- Service archive: shared containers, cards, type roles and empty state.
- Project/service detail: shared buttons, prose, accordions and related cards; related project thumbnails are restored.
- Journal archive, article detail, generic page and search: shared containers, cards, prose, fields, type and link primitives.
- Legacy global .container, .section-pad, generic button, filter-button, article-card and related component styles have been retired from their migrated surfaces.
- Homepage generic heading reset was narrowed so Tailwind spacing and shared heading roles are not blocked by high-specificity element selectors.

### Latest source measurements

Measured from the current branch source during this pass:

| File | Lines | !important | Notes |
|---|---:|---:|---|
| assets/src/css/main.css | 3,273 | 11 | Remaining layout/composition CSS still requires a second audit |
| assets/src/css/pages/home/home.css | 743 | 7 | Most !important use is reduced-motion/visibility behavior |
| assets/src/css/components.css | 491 | 1 | Shared component contract; one reduced-motion override |
| footer.php | — | 0 inline-style blocks | Particle rendering remains as unique artwork |
| page-about.php | — | 0 inline-style blocks | Shared composition |
| page-insights.php | — | 0 inline-style blocks | Shared editorial composition |

The remaining !important declarations are concentrated in the honeypot, reduced-motion safeguards and animation/visibility overrides. They still need a final selector-by-selector review; they are not being treated as automatically acceptable.

## Remaining work before completion

### P0 — Complete the second CSS and component audit

- Review every remaining selector in main.css and home.css for duplicate declarations, dead code, high-specificity element selectors and page-local type/surface overrides.
- Review header navigation, language switcher, mobile menu and their focus/open/active states against the shared component contract.
- Review the project wizard stepper, validation, error/success states and keyboard focus when steps change.
- Review project/service detail layouts, facts, gallery/lightbox, process sidebar, pagination and empty states for consistent type, spacing, wrapping and normal-flow content.
- Check every remaining legacy class against actual PHP/JS consumers before removing it. Animation hooks such as v3-* may remain only where scripts or unique composition require them.

### P0 — Verify the runtime theme mapping

- Check light, dark and system theme values for every shared semantic token outside the homepage root.
- Check selected filters and choice cards in both themes for explicit foreground/background contrast.
- Check header, footer, fields, buttons, cards, accordion and rich content in FA/EN/AR.
- Check font fallback and line-height with long Persian/Arabic strings.

### P1 — Rendered validation

- Deploy the latest audit branch to the isolated LocalWP preview only after source/build checks.
- Inspect actual rendered pages at 320, 360, 390, 430, 768, 1024, 1280, 1440, 1920 and 2560 CSS pixels.
- Verify no overlap, clipping, horizontal overflow, text truncation, button collision, broken grid or focus-ring clipping.
- Verify the live LocalWP preview is running the latest branch build, not the earlier copied preview.
- Run Vite build and PHP lint again after the final source edits; do not rely on an earlier green run if commits have changed since then.

## Current validation status

The last recorded GitHub Actions run for commit 09edcca completed successfully:

- Vite dependency install and production build: passed.
- PHP lint for theme PHP files: passed.

A subsequent shared-button wrapping adjustment has been committed after that run. CI must be rerun against the latest branch head before this pass can be called validated. Rendered visual validation is also still outstanding; no claim of pixel-level or browser-visual verification is made here.

## Acceptance criteria

- One shared source of truth for all common controls, type roles, containers, spacing, surfaces and interaction states.
- No page-local button, field, filter, heading, card or accordion system remains.
- No fixed heights or absolute positioning for content-bearing elements.
- No overlap or clipping across languages, themes and required viewport widths.
- Build, PHP lint, accessibility checks and rendered LocalWP review all pass.
- The PR is merged only after the above conditions are met.
