# Donut Design — Shared Design System

**Status:** Active implementation contract for the complete WordPress theme.  
**Implementation:** Tailwind CSS v4 + shared dd-* component layer.  
**Branch:** audit/home-foundation-2026-12-26.

## 1. Non-negotiable rules

1. Shared visual decisions have one source of truth: Tailwind theme tokens and assets/src/css/components.css.
2. Templates compose shared components with Tailwind utilities. They do not redefine shared typography, button dimensions, control states, card surfaces, radii or interaction timing.
3. Page CSS is allowed for composition and unique artwork: grids with a unique editorial purpose, canvas/particles, 3D treatments, scroll choreography and image geometry. It must not become a second button, card, form or typography system.
4. Content stays in normal document flow. Do not absolutely position headings, paragraphs, buttons or text-bearing card content. Decorative artwork may use absolute positioning.
5. Text-bearing cards grow with content. No fixed card heights, clipping or hidden overflow around content.
6. Every translated string must be safe in Persian/Arabic RTL and English LTR. Long labels wrap; controls must not clip or overlap.
7. Retire legacy rules only after every consumer has migrated. Do not layer a new class over a legacy component and leave both competing for the same property.

## 2. Foundations

### Semantic colors

Components consume these roles, not page palette variables:

- --dd-canvas
- --dd-surface, --dd-surface-raised
- --dd-text, --dd-text-muted, --dd-text-subtle
- --dd-border
- --dd-accent, --dd-accent-hover, --dd-on-accent
- --dd-focus
- --dd-elevation

Light/dark mode changes token values, not component definitions. Selected states define foreground, background and border explicitly. A selected control must never depend on inherited text color. The validated theme preference is rendered on the root element before styles load; system mode follows `prefers-color-scheme`, and the theme toggle exposes its resolved state through `aria-pressed` and localized labels.

The immersive homepage may scope a distinct dark/light palette on `#v3`, but it must expose the same `--dd-*` semantic contract. Legacy aliases (`--bg`, `--ink`, `--card`, `--acc`, etc.) are reserved for existing artwork/animation code; new UI components must consume semantic tokens directly.

### Typography

Font families:

- English body: DM Sans
- English display: Poppins
- Persian and Arabic: IRANYekanXFaNum

Shared Tailwind type roles:

- text-display
- text-heading-1, text-heading-2, text-heading-3
- text-body, text-small, text-caption

The corresponding component roles are dd-display, dd-heading-1/2/3, dd-copy and dd-meta. RTL line-height and letter-spacing adjustments are applied to these shared roles, not duplicated in individual templates.

Legacy variables such as --text-h1, --text-h2, --text-description and page-specific hero variables are migration debt. New components must not consume them.

### Layout rhythm

- Content container: dd-container / max-w-content
- Wide container: dd-container--wide / max-w-wide
- Horizontal page padding: px-page-x
- Standard section rhythm: py-section-y or dd-section
- Compact section rhythm: dd-section--compact

Do not reintroduce .container or .section-pad. Use logical properties and Tailwind responsive utilities.

### Shape and motion

- Control radius: rounded-control
- Card radius: rounded-card
- Surface radius: rounded-surface
- Panel radius: rounded-panel
- Standard easing: ease-standard
- Shared elevation: --dd-elevation

## 3. Shared component contracts

| Component | Classes | Contract |
|---|---|---|
| Buttons | dd-button, dd-button--primary/secondary/tertiary, dd-button--sm/lg | 48px default minimum height, 40px small, 56px large; wrap long labels; visible focus; consistent hover/active/disabled |
| Icon button | dd-icon-button | 44px square target, shared border, focus and hover |
| Filters | dd-filter | 40px minimum height; explicit aria-pressed / aria-selected foreground and background |
| Cards | dd-card, dd-card--interactive | Shared surface, border, radius and interaction; utilities control composition only |
| Card media and links | dd-card-media, dd-card-link | Shared image crop/hover behavior and visible keyboard focus for nested card links |
| Navigation | dd-nav-link, dd-language-switcher | Shared active/current state, hover, focus and compact language selection |
| Feedback | dd-alert, dd-alert--error/success | Shared form status surface, border, spacing and semantic state |
| Media controls | dd-media-trigger | Shared focus treatment for gallery/lightbox triggers |
| Surfaces | dd-surface, dd-glass-card | Shared semantic surfaces; glass is reserved for layered visual composition |
| Type | dd-display, dd-heading-1/2/3, dd-copy, dd-meta | Shared responsive type scale and RTL metrics |
| Section headings | dd-section-heading, dd-section-eyebrow | Shared eyebrow, spacing and heading alignment |
| Links | dd-text-link, dd-footer-link | Shared hit area, focus and hover; footer variant has no underline |
| Fields | dd-field, dd-form-label | 48px minimum height, shared surface/border/padding/focus |
| Choice cards | dd-choice-card | Shared selectable surface, explicit checked state and keyboard focus |
| Editorial content | dd-prose | Shared heading, paragraph, list, link, blockquote and image rhythm |
| Accordion | dd-accordion, dd-accordion__content | Shared summary hit area, open indicator, border and content spacing |
| Badges | dd-badge, dd-badge--brand | Shared compact type, height, shape and semantic color |

## 4. Interaction and accessibility

- Interactive elements provide hover, focus-visible, active, selected, disabled and loading states where applicable.
- Hover never collapses text/background contrast.
- Focus indicators are visible and not clipped by card or section overflow.
- Card links use `dd-card-link`; image wrappers use `dd-card-media`; cards with nested links expose `:focus-within` feedback.
- Mobile navigation synchronizes `aria-expanded` and its accessible label; Escape closes it and restores focus to the toggle.
- Wizard steps expose group/label relationships, hide inactive steps from assistive technology, and move focus to the new step heading.
- Lightboxes expose modal semantics, trap Tab focus, close on Escape/backdrop, and return focus to the triggering thumbnail.
- Filters synchronize visual state with aria-pressed.
- Radio choice cards expose a visible checked state and keyboard focus.
- Accordions use native details/summary semantics.
- Reduced-motion preferences are respected by shared components and bespoke animation code.
- Do not use color alone to convey selection or status.

## 5. Responsive and direction contract

- Use the Tailwind breakpoint scale consistently; avoid new one-off breakpoints.
- The header collapses to its mobile navigation before tablet widths can crowd the desktop links and primary CTA.
- Use min-w-0, max-w-full, wrapping and logical spacing where content may expand.
- Persian and Arabic use RTL; English uses LTR. Direction changes alignment and reading order, not component dimensions or hierarchy.
- Test long translated headings, buttons, filters, card titles and form labels at narrow widths.
- Touch targets remain at least 40px for compact controls and 44px for icon-only controls.

## 6. Page implementation boundaries

Templates use shared primitives for containers, sections, headings, copy, buttons, filters, cards, fields, choice cards, prose and accordions.

Page-specific CSS may remain for:

- Home hero/particle artwork, stacked project-card choreography, 3D service treatment and Double Diamond scroll animation. Hero text and CTA actions remain in normal flow; project cards use content-driven height.
- Footer particle donut and orbit geometry.
- Project/service image geometry, galleries and bespoke detail composition.
- Wizard step visibility/stepper behavior and other unique layout orchestration.

These exceptions must not override shared component type, color, dimensions, radii or interaction states.

## 7. Validation before merge

- Languages: FA (RTL), EN (LTR), AR (RTL) wherever translated content exists.
- Themes: explicit light, explicit dark, system light and system dark.
- Viewports: 320, 360, 390, 430, 768, 1024, 1280, 1440, 1920 and 2560 CSS pixels.
- Content: long strings, missing images, empty/populated lists, long project/service names and form error/success states.
- Interaction: mouse, keyboard, touch, focus-visible, selected, disabled, Escape and reduced motion.
- Engineering: Vite production build, PHP lint for every PHP file, static scan for legacy classes/duplicate overrides and rendered browser checks.
- Do not merge until the full matrix is checked and the preview is verified in the actual LocalWP environment.
