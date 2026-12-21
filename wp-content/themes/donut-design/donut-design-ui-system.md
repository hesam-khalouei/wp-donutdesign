# Donut Design — Website Design System

**Version:** 1.0  
**Design Reference:** Approved Homepage V4  
**Status:** Master Design System  
**Scope:** Entire Donut Design Website

---

# 1. Purpose & Vision

This document defines the visual identity, design principles, interaction patterns, component standards, and implementation rules for the entire Donut Design website.

The approved Homepage V4 is the primary visual reference.

Every existing and future page must follow this design system.

The goal is not to make every page look identical. The goal is to create a consistent visual language across the entire website while allowing each page to have its own layout, storytelling, and purpose.

Pages covered by this system:

- Homepage
- Projects Archive
- Single Project / Case Study
- Services Archive
- Single Service
- About
- Insights Archive
- Single Article
- Contact
- Start a Project
- Shared Header
- Navigation
- Footer
- Forms and Interactive Components

## Core Design Vision

Donut Design should feel:

- Premium and contemporary.
- Creative and technically sophisticated.
- Minimal but visually memorable.
- Experimental without sacrificing usability.
- Confident and internationally oriented.
- Expressive through motion, geometry, and typography.
- Professional without looking like a generic corporate agency.

The website should communicate that Donut Design combines strategy, design, technology, and execution.

---

# 2. Core Visual Identity

## 2.1 Design Language

Homepage V4 establishes the following visual language:

- Atmospheric dark environments.
- Particle-based galaxy visuals.
- Three-dimensional donut geometry.
- Double Diamond-inspired visual storytelling.
- Layered compositions and spatial depth.
- Glassmorphism used selectively.
- Large editorial typography.
- Generous negative space.
- Orange as the primary brand accent.
- Smooth scroll-driven animations.
- Subtle parallax and depth transitions.

These elements define the visual identity of the website.

New pages must use the same visual language rather than introducing unrelated styles.

## 2.2 Visual Consistency

All pages must share:

- Color system.
- Typography system.
- Container widths.
- Spacing scale.
- Border-radius system.
- Button styles.
- Card styles.
- Interaction behavior.
- Animation principles.
- Theme behavior.
- RTL/LTR behavior.

Page-specific visual effects are allowed only when they support the content and remain consistent with the brand.

---

# 3. Color System

The original Donut Design orange must remain the primary brand color.

Do not replace the orange identity with another dominant color.

## 3.1 Brand Colors

| Token        | Value   | Usage                       |
| ------------ | ------- | --------------------------- |
| Brand Orange | #f16224 | Primary brand accent        |
| Dark Orange  | #d84c14 | Hover and active states     |
| Light Orange | #ff9f74 | Highlight and gradient      |
| Paper        | #f7f5f0 | Original brand background   |
| Dark         | #111210 | Original dark brand surface |

Orange is used for:

- Primary buttons.
- Important links.
- Active states.
- Progress indicators.
- Small visual markers.
- Important highlights.
- Selected interactive elements.

Avoid excessive orange usage.

Orange should remain visually meaningful.

## 3.2 Dark Theme

The dark theme is the primary visual direction of Homepage V4.

| Token                | Value                  | Usage                |
| -------------------- | ---------------------- | -------------------- |
| Background           | #07070a                | Main background      |
| Secondary Background | #100e0b                | Secondary surfaces   |
| Primary Text         | #f3efe8                | Main text            |
| Secondary Text       | #9b968c                | Supporting text      |
| Accent               | #ff5a2a                | Interactive emphasis |
| Accent Highlight     | #ffb089                | Gradient highlight   |
| Border               | rgba(243,239,232,0.13) | Dividers             |
| Card Surface         | #14120f                | Card backgrounds     |

## 3.3 Light Theme

| Token                | Value               | Usage                |
| -------------------- | ------------------- | -------------------- |
| Background           | #f6f2ea             | Main background      |
| Secondary Background | #ece6da             | Secondary surfaces   |
| Primary Text         | #15120e             | Main text            |
| Secondary Text       | #6b6459             | Supporting text      |
| Accent               | #e0401a             | Interactive emphasis |
| Accent Highlight     | #ff9f74             | Gradient highlight   |
| Border               | rgba(21,18,14,0.13) | Dividers             |
| Card Surface         | #fffdf8             | Card backgrounds     |

## 3.4 Color Rules

- Use CSS variables for all theme-dependent colors.
- Never hard-code dark colors into components that must support light mode.
- Never hard-code light colors into components that must support dark mode.
- Use semantic tokens instead of defining new colors for every page.
- Maintain sufficient contrast.
- Avoid introducing additional dominant accent colors.
- Use gradients sparingly.
- Every component must work in both themes.

The global theme controller in the shared header is the source of truth.

Individual pages must not introduce independent theme switches.

---

# 4. Typography System

Typography must be consistent across all pages and languages.

## 4.1 Font Families

Use the existing project font configuration.

Current established font setup:

- Persian: IRANYekanXFaNum
- English body: DM Sans
- English display/headings: Poppins

Homepage V4 currently uses Vazirmatn in its local typography declarations. During system integration, preserve the approved homepage appearance while consolidating font declarations into the existing global font system.

Do not introduce unrelated font families on individual pages.

## 4.2 Typography Rules

- Avoid Georgia and decorative serif substitutions.
- Avoid unnecessary italic text.
- Use strong, clean display typography.
- Use consistent heading weights.
- Keep body text readable.
- Use comfortable line heights.
- Avoid excessive letter spacing in Persian.
- Use fluid typography with `clamp()`.
- Maintain proper typography hierarchy.

## 4.3 Suggested Typography Scale

| Element         | Suggested Size            |
| --------------- | ------------------------- |
| Hero Heading    | clamp(42px, 7.4vw, 118px) |
| Section Heading | clamp(40px, 6vw, 92px)    |
| Page Heading    | clamp(42px, 6vw, 88px)    |
| Card Heading    | clamp(24px, 2.6vw, 34px)  |
| Body Text       | 16px–18px                 |
| Supporting Text | 14px–16px                 |
| Eyebrow / Label | 11px–14px                 |

These values are references, not rigid requirements.

---

# 5. Layout System

## 5.1 Main Container

Reference maximum width:

`1280px`

Suggested implementation:

```css
.container {
  width: min(1280px, calc(100% - 48px));
  margin-inline: auto;
}
```

Use a shared container system across all templates.

Do not define unrelated content widths for every page.

## 5.2 Spacing

Use consistent spacing between:

- Sections.
- Headings.
- Paragraphs.
- Cards.
- Buttons.
- Metadata.
- Images.

Suggested section spacing:

```css
padding-block: clamp(90px, 11vw, 160px);
```

Avoid cramped layouts.

Avoid excessive empty space that disconnects related content.

## 5.3 Grid System

Use CSS Grid for:

- Project collections.
- Service collections.
- Article collections.
- Feature sections.

Use Flexbox for:

- Navigation.
- Buttons.
- Metadata.
- Small aligned groups.

Responsive layouts must be deliberately designed.

---

# 6. Shape & Surface System

The design language uses soft, rounded geometry.

## 6.1 Border Radius

| Component      | Radius    |
| -------------- | --------- |
| Project Cards  | 32px      |
| Service Cards  | 26px      |
| Glass Cards    | 20px      |
| Standard Cards | 22px      |
| Buttons        | 999px     |
| Inputs         | 14px–18px |

Use the same radius family across all pages.

Avoid mixing unrelated sharp and rounded styles.

## 6.2 Card Surfaces

Cards may use:

- Theme-aware solid backgrounds.
- Subtle translucent surfaces.
- Glassmorphism.
- Soft borders.
- Restrained shadows.
- Subtle hover transformations.

Glassmorphism should be selective.

Do not apply blur to every component.

## 6.3 Shadows

- Use soft shadows.
- Avoid excessive contrast.
- Use orange glow only for important interactive elements.
- Ensure shadows work in both themes.
- Avoid multiple heavy shadow layers.

---

# 7. Button & Interaction System

All buttons must use a consistent visual language.

## 7.1 Primary Button

Characteristics:

- Pill-shaped.
- Orange background.
- High-contrast text.
- Clear action label.
- Optional directional icon.
- Subtle orange shadow.
- Smooth hover transition.

## 7.2 Secondary Button

Characteristics:

- Transparent or theme-aware background.
- Subtle border.
- Primary text color.
- Orange hover state.
- Pill-shaped.

## 7.3 Button Behavior

All interactive elements must have:

- Default state.
- Hover state.
- Focus-visible state.
- Active state.
- Disabled state where applicable.

Buttons must not overlap adjacent sections.

Hero CTAs must remain inside the hero composition.

Avoid fixed positioning for ordinary buttons.

---

# 8. Motion & Animation System

Motion is an important part of the Donut Design identity.

However, animation must always support the user experience.

## 8.1 Approved Motion Types

- Particle animations.
- Scroll-driven transitions.
- Sticky storytelling.
- Fade and reveal animations.
- Subtle parallax.
- Controlled 3D transformations.
- Card tilt.
- Image scale transitions.
- Progress animations.
- Organic geometric movement.

## 8.2 Animation Principles

- Smooth and controlled.
- Purposeful rather than decorative.
- Consistent easing.
- Consistent duration.
- No unnecessary movement.
- No excessive simultaneous animations.
- No scroll hijacking.
- No interference with navigation or content.

## 8.3 Interaction Rules

- Decorative layers must never block buttons or links.
- Decorative canvases should use `pointer-events: none`.
- Scroll effects must have static fallbacks.
- Animations must respect `prefers-reduced-motion`.
- Mobile animations should be simplified when necessary.
- Do not animate content in a way that makes it difficult to read.

## 8.4 Shared Motion Utilities

Create reusable animation patterns for:

- Section reveal.
- Card reveal.
- Hover lift.
- Image zoom.
- Button interaction.
- Scroll progress.

Do not implement unrelated animation systems on every page.

---

# 9. Homepage Signature Visuals

The following elements define the current homepage identity.

They may be reused on other pages, but should not all be repeated everywhere.

## 9.1 Galaxy / Particle System

The particle system creates depth and atmosphere.

Rules:

- Background and foreground layers must remain separated.
- Canvas layers must not block interaction.
- Particle density must be optimized for mobile.
- Effects must fade out when their relevant section is no longer active.
- Canvas rendering must not obscure content.

## 9.2 Donut Geometry

The donut is a central brand metaphor.

Rules:

- Preserve its visual identity.
- Use three-dimensional depth.
- Avoid generic loading-spinner behavior.
- Use motion intentionally.
- Keep mobile compositions readable.

## 9.3 Double Diamond

The Double Diamond represents the design process.

Rules:

- Connect its appearance to the particle and donut language.
- Use the brand accent.
- Keep stage indicators understandable without animation.
- Maintain visual clarity on mobile.

## 9.4 Glass Process Cards

Use:

- Translucent backgrounds.
- Subtle borders.
- Controlled blur.
- Soft shadows.
- Layered depth.

Active cards may become more prominent.

Inactive cards must remain readable.

---

# 10. Shared Components

The following component families should be reusable throughout the website.

## 10.1 Section Heading

Standard structure:

- Eyebrow.
- Main heading.
- Supporting paragraph.
- Optional CTA.

Maintain consistent spacing and typography.

## 10.2 Project Card

Must support:

- Featured image.
- Project title.
- Category.
- Optional description.
- Link to project detail.

Rules:

- Consistent image ratio.
- Consistent radius.
- Shared hover behavior.
- Responsive layout.
- Content must come from WordPress.

## 10.3 Service Card

Must support:

- Service title.
- Short description.
- Optional icon or visual.
- Link to service detail.

Reuse the same service-card visual language across homepage and service pages.

## 10.4 Metadata

Use compact metadata for:

- Project categories.
- Services.
- Client.
- Role.
- Year.
- Reading time.
- Article categories.

Metadata should remain secondary to the main heading.

## 10.5 FAQ

- Clear question hierarchy.
- Consistent accordion behavior.
- Accessible keyboard interaction.
- Smooth expansion.
- Theme-aware surfaces.

## 10.6 Forms

All forms must share:

- Input styling.
- Label styling.
- Focus states.
- Validation states.
- Error messages.
- Success messages.
- Consistent spacing.
- Mobile-friendly touch targets.

## 10.7 Footer

The footer must use:

- Shared typography.
- Shared theme tokens.
- Consistent spacing.
- Consistent navigation hierarchy.
- Clear contact information.
- Proper language support.

---

# 11. Page Design Guidelines

Each page has its own purpose but must use the same design system.

## 11.1 Projects Archive

Design direction:

- Strong editorial introduction.
- Large page heading.
- Clear category filters.
- Image-led project cards.
- Consistent card dimensions.
- Smooth reveal animations.
- Clean responsive grid.

Avoid excessive decorative elements.

The projects themselves should remain the focus.

## 11.2 Single Project

Design direction:

- Strong project title.
- Large hero media.
- Clear project metadata.
- Editorial storytelling.
- Large visual sections.
- Consistent spacing.
- Related projects and services.

Suggested content structure:

1. Introduction.
2. Project Overview.
3. Challenge.
4. Strategy.
5. Process.
6. Solution.
7. Results.
8. Related Work.

Only use information that actually exists in project content.

Do not invent metrics or client claims.

## 11.3 Services Archive

Design direction:

- Strong introductory section.
- Clear service positioning.
- Shared service cards.
- Consistent category treatment.
- Clear CTA.

The page should communicate the studio's capabilities without looking like a generic service catalog.

## 11.4 Single Service

Design direction:

- Strong service heading.
- Outcome-oriented introduction.
- Clear explanation of the offering.
- Process and deliverables.
- Relevant project connections.
- FAQ where useful.
- Strong closing CTA.

## 11.5 About

Design direction:

- Brand story.
- Studio philosophy.
- Approach to design and technology.
- Capabilities.
- Working model.
- Selected work.
- CTA.

Important business positioning:

Donut Design is an independent design and technology studio, not a large permanent in-house agency team.

The studio lead manages client relationships and projects and brings in collaborators according to project requirements.

Do not represent the studio as a large permanent staff.

## 11.6 Insights Archive

Design direction:

- Editorial typography.
- Strong article titles.
- Consistent article cards.
- Category labels.
- Publication metadata.
- Comfortable reading layout.

## 11.7 Single Article

Design direction:

- Prioritize reading experience.
- Use readable line lengths.
- Clear heading hierarchy.
- Consistent typography.
- Subtle content transitions.
- Related articles where useful.

Avoid excessive animation inside long-form content.

## 11.8 Contact

Design direction:

- Clear contact message.
- Simple form.
- Strong CTA.
- Trust-building information.
- Consistent form components.

## 11.9 Start a Project

Design direction:

- Clear project inquiry process.
- Easy-to-understand form fields.
- Logical progression.
- Helpful explanations.
- Clear submission feedback.

Avoid unnecessary complexity.

---

# 12. Dark & Light Theme

The global header theme controller is the source of truth.

Rules:

- Do not create independent page-level theme toggles.
- Every page must respond to the global theme.
- All cards must support both themes.
- All inputs must support both themes.
- All overlays must support both themes.
- Borders and shadows must adapt.
- Images and visual effects must remain appropriate.

Use shared CSS variables.

Do not build separate duplicated stylesheets for each theme unless technically necessary.

The global theme state must be standardized and consistently detected across the entire theme.

---

# 13. Persian RTL & English LTR

The website uses Polylang.

Persian and English must be treated as equally important layouts.

## 13.1 Direction

- Persian: RTL.
- English: LTR.
- Arabic: RTL where enabled.

Use the active Polylang language when available.

## 13.2 CSS Rules

Prefer logical CSS properties:

```css
margin-inline-start
margin-inline-end
padding-inline
inset-inline-start
inset-inline-end
border-inline-start
text-align: start
```

Avoid unnecessary hard-coded `left` and `right`.

## 13.3 RTL/LTR Checklist

Verify:

- Header.
- Navigation.
- Hero.
- Buttons.
- Cards.
- Filters.
- Forms.
- Breadcrumbs.
- Metadata.
- Footer.
- Icons.
- Mixed-language text.
- Numbers and dates.

Directional icons should be mirrored only when their meaning requires it.

Do not mirror decorative elements automatically.

---

# 14. Responsive Design

## Desktop

- Large typography.
- Generous spacing.
- Rich compositions.
- Controlled 3D effects.
- Multi-column layouts.
- Sticky storytelling where appropriate.

## Tablet

- Reduce grid columns.
- Simplify complex compositions.
- Reduce particle density.
- Adjust typography.
- Avoid cramped cards.

## Mobile

- Prioritize content and CTA visibility.
- Use deliberate single-column layouts.
- Keep touch targets comfortable.
- Simplify particle and 3D effects.
- Recompose the Double Diamond.
- Avoid horizontal overflow.
- Keep hero CTA inside the hero.
- Avoid unnecessary sticky elements.
- Preserve readability in both RTL and LTR.

Mobile is a separate composition, not a scaled-down desktop design.

---

# 15. Accessibility & Performance

Every page must:

- Maintain readable contrast.
- Provide visible keyboard focus.
- Use semantic HTML.
- Use logical heading order.
- Use descriptive links and buttons.
- Include useful image alt text.
- Mark decorative imagery appropriately.
- Respect reduced-motion preferences.
- Avoid layout shifts.
- Optimize image loading.
- Avoid unnecessary animation libraries.
- Keep JavaScript efficient.

Animations must never prevent access to important content.

---

# 16. WordPress Architecture Rules

The design system must respect the existing WordPress architecture.

Important existing structures:

- `project` Custom Post Type.
- `service` Custom Post Type.
- Existing project categories.
- Existing service categories.
- Polylang translations.
- Project-to-service relationships.

Rules:

1. Existing real service posts must be preserved.
2. Existing service categories must be preserved.
3. Old test projects must not be treated as final portfolio content.
4. Project and service cards must use WordPress data.
5. Do not hard-code content that should be dynamically queried.
6. Preserve existing relationships.
7. Preserve language-aware URLs.
8. Use existing theme helpers where appropriate.
9. Escape output correctly.
10. Do not modify the content model during a visual-only redesign without explicit approval.

Use appropriate WordPress escaping functions:

- `esc_html()`
- `esc_attr()`
- `esc_url()`
- `wp_kses_post()`

---

# 17. CSS & JavaScript Architecture

The homepage currently contains substantial page-specific CSS and JavaScript.

As the rest of the website is redesigned, shared foundations should be extracted into reusable theme assets.

Recommended architecture:

## Global

- Design tokens.
- Typography.
- Container system.
- Buttons.
- Cards.
- Forms.
- Navigation.
- Footer.
- Shared motion utilities.

## Page Specific

- Unique page layouts.
- Unique storytelling interactions.
- Page-specific visual effects.
- Page-specific scripts.

Rules:

- Never copy the entire homepage stylesheet into every page.
- Avoid duplicate component definitions.
- Use consistent class naming.
- Scope page-specific CSS.
- Avoid broad selectors that affect unrelated templates.
- Initialize scripts only when their relevant elements exist.
- Keep decorative layers inside their intended stacking contexts.

---

# 18. Design Implementation Workflow

Every page must follow this process:

1. Understand the page's purpose.
2. Identify its WordPress content source.
3. Identify relevant shared components.
4. Define the page-specific layout.
5. Apply shared design tokens.
6. Implement the page.
7. Verify dark theme.
8. Verify light theme.
9. Verify Persian RTL.
10. Verify English LTR.
11. Verify desktop.
12. Verify tablet.
13. Verify mobile.
14. Test interactions.
15. Test accessibility.
16. Test WordPress queries and relationships.
17. Compare the result against Homepage V4.
18. Update this document only when a system-wide design decision changes.

---

# 19. Definition of Done

A page is complete only when:

- It belongs visually to the Homepage V4 design language.
- It uses shared design tokens.
- It uses consistent typography.
- It uses consistent buttons and cards.
- It supports dark and light themes.
- It supports Persian RTL and English LTR.
- It works on desktop, tablet, and mobile.
- It has no horizontal overflow.
- Animations are smooth and purposeful.
- Content remains readable.
- Buttons and links remain accessible.
- WordPress content is dynamically loaded where appropriate.
- Polylang translations work correctly.
- Existing content relationships remain intact.
- No unrelated visual system has been introduced.

---

# 20. Homepage V4 Reference

The approved Homepage V4 is the primary visual reference.

Its main visual and interaction characteristics:

- Atmospheric dark hero.
- Particle galaxy.
- Three-dimensional donut transformation.
- Double Diamond process visualization.
- Scroll-driven storytelling.
- Layered project presentation.
- 3D service cards.
- Glass process cards.
- Smooth section transitions.
- Dark/light theme support.
- Persian RTL and English LTR.

These effects are not mandatory on every page.

The visual language is mandatory; the exact effects are selected according to each page's purpose.

---

# MASTER RULE

Every page must feel unmistakably like Donut Design.

Consistency comes from shared design foundations, not from repeating the same layout everywhere.

Homepage V4 defines the visual identity.

All other pages must extend that identity with clarity, restraint, quality, and purpose.
