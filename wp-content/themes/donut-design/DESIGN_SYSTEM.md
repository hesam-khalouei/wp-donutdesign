# Donut Design — Design System

This document is the implementation contract for the shared visual system.

## Scope and rollout

- Build the system once in Tailwind CSS v4.
- Apply it to the complete homepage first, then reuse the same primitives on the remaining templates.
- Keep bespoke CSS only for unique composition, canvas/particle rendering, scroll choreography and other artwork that cannot be represented cleanly by utilities.
- Do not create page-local variants of shared controls.

## Foundations

### Semantic color roles

Use semantic roles rather than hard-coded colors in components:

- canvas
- surface / surface-raised
- content / content-muted / content-subtle
- border
- brand / brand-hover / on-brand
- focus
- elevation

Light and dark modes must change token values, not component definitions. Selected controls must always define both foreground and background.

### Typography

Use the shared font families already shipped with the theme:

- English body: DM Sans
- English display: Poppins
- Persian and Arabic: IRANYekanXFaNum

Use the Tailwind type scale: display, heading-1, heading-2, heading-3, body, small and caption. Persian and Arabic may use language-specific line-height adjustments, but must preserve the same hierarchy.

### Layout rhythm

Use the shared spacing scale and semantic page/section spacing tokens. Do not assign arbitrary per-section padding, card gaps or control heights where a shared token exists.

### Shape and elevation

Use shared control, card, panel and surface radii. Use the same elevation token for comparable interactive surfaces.

## Component contracts

- Button: primary, secondary, tertiary; sm, default and lg; consistent 48px default minimum height, 40px small and 56px large.
- Icon button: 44px square target.
- Filter/chip: consistent 40px minimum height and explicit pressed/selected foreground and background.
- Card: shared surface, border, radius and transition; bespoke card composition may add layout only.
- Section heading: shared eyebrow, heading hierarchy, spacing and responsive alignment.
- Text link: shared underline, hit area and hover behavior.
- Field: shared height, padding, surface, border and focus treatment.
- Accordion: shared summary hit area, icon behavior, border and content spacing.
- Badge: shared compact height, typography and shape.

## Interaction rules

- Every interactive element has default, hover, focus-visible, active, selected, disabled and loading states where applicable.
- Hover never changes text and background to the same or near-identical colors.
- Keyboard focus is visible and not clipped.
- Motion respects prefers-reduced-motion.
- Do not rely on color alone to communicate selected state; preserve aria-pressed/aria-selected semantics.

## Responsive and direction rules

- Use Tailwind breakpoints consistently; avoid one-off breakpoint values.
- Use logical properties/utilities for inline direction and alignment.
- RTL/LTR changes reading direction and directional iconography, not component dimensions or hierarchy.
- Mobile controls retain touch-friendly target sizes.

## Acceptance checklist

- No duplicated button/filter/card/accordion implementations on the homepage.
- Shared components use semantic tokens only.
- No arbitrary hex colors in shared component styles.
- No one-off control heights, radii, padding or hover transitions.
- Home works in FA, EN and AR; light and dark; mobile, tablet and desktop.
- Build, PHP lint and visual review pass before merge.


## Homepage implementation notes

The homepage consumes the same semantic color roles as the shared component library. Its dark/light palette is mapped to semantic tokens inside the homepage root; components must never read the legacy palette variables directly.

### Shared classes currently used on Home

- Typography: `dd-display`, `dd-heading-1`, `dd-heading-2`, `dd-heading-3`, `dd-meta`.
- Controls: `dd-button`, `dd-filter`, `dd-badge`, `dd-badge--brand`.
- Surfaces: `dd-card`, `dd-card--interactive`, `dd-surface`, `dd-glass-card`.
- Content: `dd-container`, `dd-container--wide`, `dd-section`, `dd-section-heading`, `dd-section-eyebrow`, `dd-accordion`.

Use Tailwind utilities in template markup for composition, spacing, responsive grids and alignment. Keep page CSS only for unique visual composition (hero/particle artwork, stacked project-card choreography, 3D service treatment and the scroll-driven Double Diamond animation). A page-specific selector must not redefine a shared component's typography, surface, dimensions, spacing or interaction states.

The Home root maps its light and dark palette to `--dd-canvas`, `--dd-surface`, `--dd-surface-raised`, `--dd-text`, `--dd-text-muted`, `--dd-text-subtle`, `--dd-border`, `--dd-accent`, `--dd-accent-hover`, `--dd-on-accent`, `--dd-focus` and `--dd-elevation`. All selected controls must explicitly set foreground and background from these semantic roles.


Remaining `v3-*` classes on Home are retained only where they are required by animation/scroll scripts, artwork layers or bespoke composition. They are implementation hooks, not a second component library. Do not add shared button, card, typography, spacing or control styling to these hooks.
