# Donut Design — Full-Site Design System Audit

**Status:** Audit baseline recorded; implementation is not yet complete.  
**Scope:** All theme templates, shared shell, reusable cards, global CSS, homepage CSS/JS, and the existing design-system contract on `audit/home-foundation-2026-12-26`.

## Executive finding

The current branch is a partial homepage migration, not a site-wide design-system implementation. The existing `DESIGN_SYSTEM.md` explicitly scopes rollout to the homepage first and says remaining templates will be migrated later. That is why the homepage, header, footer, About, Insights, forms, archives, and detail pages still look and behave like separate design systems.

The current preview must not be treated as final or production-ready.

## Files and surfaces inspected

- Global shell: `header.php`, `footer.php`, `functions.php`, `style.css`.
- Homepage: `front-page.php`, `assets/src/css/pages/home/home.css`, `assets/src/js/pages/home/index.js`, theme sync, project filters, scroll effects, particle engine.
- Static pages: `page-about.php`, `page-contact.php`, `page-insights.php`, `page-start-a-project.php`, `page.php`.
- Project templates: `archive-project.php`, `single-project.php`, `template-parts/cards/project.php`.
- Service templates: `archive-service.php`, `single-service.php`, `template-parts/cards/service.php`.
- Editorial/search templates: `archive.php`, `single.php`, `search.php`, `searchform.php`.
- Foundations: `assets/src/css/main.css`, `assets/src/css/components.css`, `assets/src/css/pages/about/about.css`, `DESIGN_SYSTEM.md`, `AI_WORKFLOW.md`.

## Confirmed findings

### P0 — Multiple competing component systems

The homepage partially uses `dd-*` components, but the rest of the site still uses independent implementations:

- Header CTA: `.header-cta`.
- Footer CTA: `.footer-cta-button`.
- Legacy buttons: `.button`, `.button-primary`, `.button-dark`, `.button-ghost`, `.button-small`.
- About buttons: `.v3-btn`, `.v3-ghost`.
- Insights CTA: `.v3-btn`, `.in-btn`.
- Archive filters: `.filter-button`; homepage filters use `.dd-filter`.
- Form controls use page-specific label/input/select/textarea rules.
- Project and service cards use legacy `.project-card` and `.service-card`; homepage cards use a different structure.

The Footer CTA button is still `footer-cta-button`, with its own 54px height, 13px radius, 12px type, 22px horizontal padding, custom hover and arrow movement. It does not consume the shared `dd-button` contract.

### P0 — Typography has multiple sources of truth

The Tailwind theme defines semantic type tokens, but `:root` also retains a second legacy scale:

- New: `--text-display`, `--text-heading-1/2/3`, `--text-body`, `--text-small`, `--text-caption`.
- Legacy: `--text-h1/h2/h3`, `--text-description`, `--leading-tight/heading/body/relaxed`, plus page-specific hero title variables.
- Global body typography, legacy page heading rules, homepage `#v3 h1/h2/h3` rules, inline About/Insights styles, and component typography all coexist.

Persian line-height adjustments are necessary, but must be explicit language tokens attached to the shared type roles rather than independent per-page heading rules.

### P0 — Container and spacing systems are duplicated

- Legacy `.container` uses `--container: 1240px` and a width calculation.
- New `.dd-container` uses Tailwind `max-w-content` and `px-page-x`.
- Legacy `.section-pad` uses fixed desktop/mobile padding values.
- New `.dd-section` uses Tailwind semantic spacing.
- About and Insights each define their own `width: min(1280px, 100% - 48px)` content wrappers.
- Home uses `.dd-container` in some sections, but the header, footer, and all legacy templates still use `.container`.

There must be one container contract with explicit content, wide, and narrow variants, plus one section rhythm.

### P0 — Legacy CSS remains the primary implementation on most pages

Current source measurements:

- `main.css`: 4,170 lines, 701 selectors, 26 media-query blocks, 13 `!important` declarations.
- `home.css`: 746 lines, 104 selectors, 5 media-query blocks, 7 `!important` declarations.
- `components.css`: 365 lines, 62 selectors.
- `footer.php`: an embedded style block of about 2,155 characters containing 40 `!important` declarations.
- `page-about.php`: an embedded style block of about 2,144 characters.
- `page-insights.php`: an embedded style block of about 2,881 characters.
- `about.css` is empty while About styling is embedded in the PHP template.

The global stylesheet also has repeated definitions: `.footer-cta-art` appears in five separate rule blocks; `.footer-cta` and `.header-inner` are redefined several times. Footer artwork selectors are repeated across multiple late-file blocks. This makes the final cascade difficult to reason about and encourages emergency overrides.

### P0 — Overlap risk is structural, not just typographic

The source contains several layout patterns that need explicit ownership:

- Footer artwork is force-laid out by an embedded override using `!important`, absolute canvas positioning and z-index layers.
- Homepage artwork uses fixed particle canvases and multiple stacking layers.
- Double Diamond uses scroll-length sections of 430vh/390vh and several absolute/sticky layers.
- Legacy page layouts contain independent fixed/minimum heights, overflow clipping, and absolute decorative elements.
- The global CSS and page CSS use different breakpoints: 380, 390, 420, 600, 720, 767, 900, 980, 1024 and others.

Decorative art may use absolute positioning; headings, paragraphs, buttons, form controls and card content must remain in normal flow. Content-bearing cards must not depend on fixed heights.

### P1 — Page-by-page migration status

| Surface | Current state | Required work |
|---|---|---|
| Header/navigation | Legacy custom styles | Shared container, nav links, icon buttons, language switcher, menu states, shared CTA |
| Home | Partial `dd-*` migration | Remove conflicting generic heading/type rules; standardize all sections and cards; preserve only bespoke art/motion |
| Footer CTA | Legacy custom button and layout | Shared button, type roles, container and section rhythm; isolate canvas art |
| Footer main/bottom | Legacy custom grid and links | Shared columns, typography, spacing, link and focus contracts |
| About | Independent `v3-*` classes and inline CSS | Full migration; replace page-specific buttons/headings/containers |
| Insights | Independent `in-*` classes and inline CSS | Shared editorial cards, grid, type, CTA and empty state |
| Contact | Legacy `.container`, `.section-pad`, `.button`, custom form | Shared layout and field/button components |
| Start a Project | Legacy wizard and controls | Shared fields, choice cards, stepper, buttons, validation and responsive layout |
| Project archive | Legacy filter/card/grid system | Shared filter, card, container, type and empty state |
| Project detail | Legacy hero, facts, content, gallery, related cards and CTA | Shared detail layout, prose, gallery controls, card and CTA |
| Service archive | Legacy archive structure | Shared listing/card/filter/empty state |
| Service detail | Legacy service layout and FAQ | Shared content/sidebar, accordion, related projects and CTA |
| Journal archive/single/search | Legacy templates, several compressed one-line PHP files | Shared editorial layout, article card, prose, pagination and search form |
| Shared project/service cards | Legacy card classes | One reusable card contract with variants only for composition |

### P1 — Content integrity discovered during the page audit

The current English About page still displays claims about a 10-person team, a dedicated design lead and project manager for every project, fixed-fee projects, and monthly team-hour partnerships. These conflict with the approved studio model: an independent studio that leads client work and brings in specialists as required, with scope-based estimates and project-based or ongoing engagement options. This must be corrected as part of the About page rebuild.

### P1 — Interaction/accessibility review

The shared JavaScript handles theme switching, navigation, project filters, the project wizard, lightbox and reveal effects. The lightbox currently closes on Escape and backdrop click, but does not implement a complete focus trap and focus restoration contract. The wizard changes steps and scrolls the form, but needs a consistent focus/validation announcement strategy. Every control must share visible focus, disabled, selected, active and reduced-motion behavior.

## Target architecture

1. **One token layer:** semantic colors, type scale, language-aware line heights, spacing, container widths, radii, borders, shadows, motion and breakpoints in Tailwind v4.
2. **One primitive layer:** container, section, stack, cluster, grid, prose, heading, eyebrow, button, icon button, text link, badge, card, field, select, textarea, checkbox/radio choice, accordion, pagination and navigation.
3. **One page-composition layer:** templates use shared primitives and Tailwind utilities; page-specific CSS is limited to unique art, canvas, particle geometry and scroll choreography.
4. **One content-flow rule:** no absolute positioning for content; no fixed heights for text-bearing cards; grid/flex children use `min-width: 0`; headings and actions wrap safely; sections grow with content.
5. **One responsive/direction contract:** logical properties; documented breakpoints; Persian/Arabic RTL and English LTR; long translated strings tested.
6. **Legacy retirement:** migrate consumers first, then delete unused legacy selectors and duplicate override blocks. Do not layer more `dd-*` classes over old classes and call that migration.

## Required validation matrix

- Languages: Persian (RTL), English (LTR), Arabic (RTL) where content exists.
- Themes: explicit light, explicit dark, system light, system dark.
- Viewports: 320, 360, 390, 430, 768, 1024, 1280, 1440, 1920 and 2560 CSS pixels.
- Content: long headings, long button labels, missing images, long project/service names, empty states, populated lists and form errors/success.
- Interactions: hover, focus-visible, active, selected, disabled, keyboard navigation, Escape, reduced motion and touch.
- Checks: Vite production build, PHP lint for every PHP file, static scan for duplicate selectors/legacy classes/`!important`, and rendered browser checks before merge.

## Acceptance criteria

- No page-local button, heading, field, card, filter or accordion implementation remains.
- One shared container and section rhythm across every template.
- All text-bearing content remains in normal flow and cards grow with content.
- No clipping of focus rings or interactive targets.
- No overlapping text, buttons, cards or artwork at the validation widths and language/theme combinations.
- The old CSS is removed only after its consumers are migrated.
- The preview is not marked final and the PR is not merged until the checks above pass.
