# Donut Design — UI System & Design Language
**Version:** 1.0  
**Created:** 2026-12-26  
**Status:** Working source of truth — validate against the current approved Home page before changing tokens.

> This document captures the design direction and project constraints established during the Donut Design work. It is not a claim that every pixel-level token has already been measured from the latest production build. When a value is not explicitly confirmed here, inspect the current Home page, source CSS, assets, and rendered site; do not invent a replacement.

## 1. Purpose

All pages of Donut Design must feel like parts of one coherent, premium design system. The Home page is the visual and interaction reference. Inner pages should inherit its design language rather than become unrelated templates.

This system governs:
- visual identity, layout, typography, spacing, colour, surfaces and borders;
- reusable components and section patterns;
- responsive behaviour, RTL/LTR parity and theme behaviour;
- motion, accessibility and performance;
- semantic HTML, technical SEO and structured data;
- WordPress/PHP implementation and the Vite/Tailwind build workflow.

## 2. Brand and positioning

Donut Design is an independent design and technology studio. It connects strategy, design and development, and can bring in collaborators when a project requires them. Do not present it as a large in-house agency or imply a fixed large team.

The brand should communicate:
- thoughtful problem-solving before visual polish;
- strategic clarity and joined-up execution;
- confidence, craft, precision and approachability;
- the ability to work with Iranian and international clients.

Core service areas include brand strategy and identity, art direction, brand books, typography, logo design, graphic design, product strategy and management, UX research, UI/UX, design systems, frontend/backend development, SEO, motion design, marketing and digital campaigns.

## 3. Home page as the canonical reference

Before editing any other page:
1. Inspect the current rendered Home page in both Persian and English, light and dark themes, desktop and mobile.
2. Inspect `front-page.php`, the CSS source files, relevant JavaScript, shared header/footer, design assets and the compiled build output.
3. Identify which Home page elements are intentional system patterns and which are unique hero/section art direction.
4. Record measured values and existing component names. Do not assume a remembered prototype is still the active implementation.

### Known approved direction (verify against current source)
- Home hero direction: **immersive**.
- Colour direction: **hybrid** — a deliberate light/dark palette rather than forcing every section into one uniform surface.
- A dark, high-impact hero has been explored, with a warm orange accent, restrained depth/orbit/ring motifs and a clear typographic hierarchy.
- Brand accent previously used: `#f16224`; a darker orange `#d84c14`; a later hero prototype used `#ff7448`. These are historical project values, not permission to mix all three arbitrarily. Inspect the current approved Home page and nominate one canonical accent token plus approved interaction shades.
- Previously established neutral/background reference: paper `#f7f5f0`; dark surfaces have used near-black such as `#111210`. Confirm current values in source before changing.
- Container reference previously used: `1240px`; radius reference: `22px`. Confirm current values and whether they are global or component-specific.
- Typography previously established: IRANYekanXFaNum for Persian (weights 100–900), DM Sans for English body text, Poppins for display/headings. Verify loaded font files, weights and current CSS declarations. Do not introduce Georgia, decorative italics or unrelated font families.
- Home page should feel expressive and distinctive, while inner pages should be more focused and content-led without losing the same visual DNA.

## 4. Design principles

1. **Consistency without monotony:** reuse the same design grammar, not identical layouts on every page.
2. **Purpose before decoration:** every section must answer a user need and have a clear role.
3. **One section, one job:** remove repeated content/sections when they communicate the same thing without adding a distinct user benefit.
4. **Hierarchy before density:** clear page title, concise introduction, scannable content and intentional CTA placement.
5. **Responsive by design:** no desktop-only compositions, overflow, clipped text or hover-only functionality.
6. **Accessible motion:** animation must respect `prefers-reduced-motion` and must never block content or navigation.
7. **Semantic implementation:** HTML elements must reflect meaning, not merely visual styling.
8. **Performance is part of design:** avoid unnecessary animation loops, oversized assets, layout shifts and duplicated scripts.
9. **Bilingual parity:** Persian and English must have equivalent meaning, quality, functionality and completeness—not necessarily literal line-by-line layout symmetry.
10. **Evidence-based changes:** inspect before editing; verify after editing.

## 5. Tokens — derive and maintain from Home

Create or maintain central tokens for:
- colour: page backgrounds, elevated surfaces, text levels, muted text, borders, accent, accent hover/active, focus ring, success/warning/error;
- typography: family, weight, size, line-height, letter spacing and text measure for display, H1–H6, body, labels, captions and buttons;
- layout: container widths, page gutters, section spacing, grid gaps and content widths;
- shape: border widths, radii, pills and dividers;
- elevation: shadows, overlays and blur only where the Home page establishes them;
- motion: duration, easing, reveal distance, hover transition and reduced-motion behaviour;
- breakpoints: use the project's actual Tailwind configuration/version and existing responsive conventions.

Rules:
- First discover the actual source of truth in CSS/Tailwind configuration. Do not create a second conflicting token system.
- Prefer named tokens and shared component classes over scattered arbitrary values.
- Avoid one-off magic numbers. If an exception is genuinely necessary, document why and scope it to that component.
- Do not use arbitrary Tailwind values as a substitute for defining a missing design token.
- Do not replace working project-specific CSS with Tailwind utilities just to increase the apparent Tailwind class count.

## 6. Layout and page composition

Every page should use the shared site shell:
- shared header/navigation and language/theme controls;
- consistent content container and page gutters;
- consistent section rhythm;
- shared footer and global CTA patterns where appropriate;
- consistent button, link, card, badge, form and breadcrumb treatments.

A page may have a unique hero composition, but it must use the same typography, colour logic, spacing scale, surfaces, buttons and motion language as Home.

Use a clear content sequence:
1. page-specific hero (one H1);
2. essential context/value proposition;
3. primary content sections in user-priority order;
4. proof, examples, process or supporting information only where useful;
5. one clear next step / CTA;
6. related content only when it adds real navigation value.

Do not force every page into the same number of sections. Do not add filler sections to make pages look equally long.

## 7. Section deduplication rules

Audit sections by **purpose and information**, not by appearance alone.

For each section, record:
- purpose / user question answered;
- unique information it contributes;
- overlap with other sections;
- whether it is required for conversion, trust, comprehension, navigation or SEO.

Merge or remove a section when:
- it repeats the same message, proof, service list, process step or CTA;
- it does not add a distinct user benefit;
- its information is already presented more clearly elsewhere.

Keep both when:
- the visual similarity hides a genuinely different purpose;
- one is a summary and the other provides necessary detail;
- the content supports different user intents or different stages of the journey.

Never delete content solely because two sections look similar. Preserve useful facts, internal links, project/service relationships, translations and SEO value when consolidating.

## 8. Component inventory and standards

Audit every instance and the shared implementation of:
- header, desktop navigation, mobile navigation, language switcher, theme switcher;
- page hero, section heading/eyebrow, breadcrumbs;
- primary/secondary/text buttons and icon links;
- project cards, service cards, article cards and related-content cards;
- grids, lists, statistics, process steps, testimonials/proof, FAQ/accordion;
- forms, labels, inputs, validation, success/error states;
- tags, badges, chips, dividers, decorative elements;
- CTA bands, pagination, empty states, footer;
- image/video/media wrappers and any canvas/WebGL/particle elements.

For every component check:
- consistent anatomy, spacing, typography, colour, border, radius and states;
- semantic markup and accessible name/keyboard/focus behaviour;
- hover, focus-visible, active, disabled, loading and error states where relevant;
- responsive behaviour and long Persian/English text;
- no duplicated CSS/JS implementations when a shared component is appropriate;
- no dead controls, fake links, inaccessible click targets or decorative elements exposed to assistive technology.

## 9. Tailwind and front-end implementation

Project context recorded: WordPress custom theme `donut-design`, Vite build, Tailwind CSS 4.x / `@tailwindcss/vite` have been used. Confirm the current `package.json`, lockfile, Vite config and CSS entry point before implementation.

Rules:
- Use the installed Tailwind version's syntax and conventions; do not copy v3 configuration patterns into v4 without checking.
- Keep source files as the source of truth; never hand-edit generated/minified `dist` assets.
- Reuse shared utilities/components and central tokens.
- Avoid conflicting utility classes, duplicated declarations, unnecessary `!important`, inline style sprawl and unbounded arbitrary values.
- Keep PHP templates readable, escaped and aligned with existing theme helpers.
- Preserve WordPress template hierarchy, hooks, enqueue strategy, Polylang integration and existing post-type/taxonomy relationships.
- Do not add a new CSS framework or component library without a clear need.
- Build after changes and inspect build output for warnings/errors.

## 10. Bilingual, RTL/LTR and theme requirements

Persian:
- correct `dir="rtl"` and language attributes;
- right-to-left reading order, alignment, icon direction and layout flow;
- Persian font and numerals according to the existing system;
- punctuation, mixed Persian/Latin strings, dates and phone/email display checked.

English:
- correct `dir="ltr"` and language attributes;
- natural English copy and left-to-right layout;
- no accidental Persian font fallback or reversed directional icons.

Both languages:
- same content intent, CTA availability, section coverage and SEO quality;
- language switcher points to the true translation when available;
- `hreflang` alternates are reciprocal and correct;
- no hard-coded direction assumptions in CSS/JS.

Light/dark:
- all surfaces, text, borders, icons, forms, cards, overlays and focus states remain legible;
- no local component theme override that conflicts with the global theme controller;
- avoid hard-coded colours that break one theme.

## 11. Motion, interaction and accessibility

- Use motion to clarify hierarchy, feedback or spatial relationships—not as decoration everywhere.
- Prefer transform/opacity animations; avoid animating layout properties when possible.
- Keep durations and easing consistent with Home.
- Respect `prefers-reduced-motion`; provide a genuinely reduced experience.
- Pause or reduce expensive animation when offscreen or when the tab is hidden.
- Avoid multiple independent `requestAnimationFrame` loops for the same visual system.
- Ensure all functionality works with keyboard and touch, not hover alone.
- Maintain visible focus, sufficient contrast, sensible heading order, form labels and accessible error messaging.
- Use appropriate alt text for meaningful images; empty alt for purely decorative images.
- Follow WCAG 2.2 AA as the target baseline.

## 12. SEO and semantic HTML baseline

SEO must be implemented at template/site level, not by adding keywords indiscriminately.

### Document/head
- unique, useful `<title>` for every indexable page;
- unique meta description;
- correct `<html lang>` and `dir`;
- canonical URL;
- correct index/follow policy (no accidental `noindex` on intended public pages);
- Open Graph title/description/type/url/image and locale where appropriate;
- Twitter/X card metadata where supported;
- favicon/site icons and theme colour where appropriate;
- valid reciprocal `hreflang` for Persian/English translations, including `x-default` only when justified;
- avoid duplicate metadata from both the theme and SEO plugin.

### Semantic structure
- one clear, descriptive H1 per page (unless a documented special case);
- logical H2/H3 hierarchy without choosing heading tags for visual size;
- `<main>`, `<header>`, `<nav>`, `<footer>`, `<section>`, `<article>`, `<aside>` used according to meaning;
- skip link and landmark labels where needed;
- descriptive internal link text;
- meaningful image alt text, dimensions, responsive images and suitable loading priority;
- lazy-load below-the-fold media; do not lazy-load the main LCP/hero image;
- no empty headings, repeated IDs, invalid nesting or clickable non-interactive elements.

### Structured data
Audit and add only schema types that accurately match visible content, such as:
- `Organization` or `ProfessionalService` (choose the most accurate representation; do not claim a physical location or team size that is not true);
- `WebSite`;
- `WebPage`;
- `BreadcrumbList` when breadcrumbs are visible and useful;
- `Service` on genuine service pages;
- `CreativeWork` / `Project`-appropriate markup only when properties are valid;
- `Article` / `BlogPosting` for editorial content.

Use JSON-LD, valid absolute URLs and stable identifiers. Do not invent ratings, reviews, prices, addresses, awards, authors or business claims. Avoid duplicate/conflicting schema from plugins. Validate output.

### Technical SEO
- XML sitemap available and correct;
- robots.txt does not block important assets/pages and does not expose staging;
- correct HTTP status, redirects, trailing-slash consistency and canonicalisation;
- no broken internal links, orphan pages or accidental duplicate indexable URLs;
- pagination/archive handling is intentional;
- image filenames and alt text are descriptive without keyword stuffing;
- Open Graph images have suitable dimensions and absolute URLs;
- Core Web Vitals: LCP, INP and CLS; avoid layout shifts and excessive JS;
- verify with rendered HTML and Search Console/SEO plugin data when available.

### Content SEO
- unique search intent and useful content per page;
- natural primary topic and related language in title, H1, introduction and body;
- no keyword stuffing or boilerplate descriptions reused across pages;
- useful internal links among services, projects and relevant pages;
- Persian and English keyword research/content should be handled independently, not translated mechanically.

## 13. WordPress-specific constraints

- Keep existing CPTs (`project`, `service`) and their real content/categories/relationships intact.
- Existing project test content must not be reintroduced as final portfolio content.
- Do not delete, rename or detach real service posts or service categories without explicit approval.
- Preserve Polylang translation links and language-specific URLs.
- Use WordPress escaping (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`) according to output context.
- Use `wp_head()`, `wp_footer()`, `body_class()`, `language_attributes()` and theme hooks correctly.
- Avoid hard-coded URLs when WordPress APIs/helpers exist.
- Do not modify database content or perform destructive migrations during a visual audit without approval.

## 14. Definition of done

A page is ready only when:
- it clearly belongs to the same design system as Home;
- all sections have distinct purpose and redundant sections are consolidated;
- all component instances pass visual, responsive, accessibility and state checks;
- Persian/English, RTL/LTR and light/dark modes have been checked;
- SEO metadata, semantics, links, schema and indexability have been checked;
- no console errors, PHP warnings/notices, broken assets or build errors remain;
- no unintended visual regressions appear on Home or other pages;
- screenshots or a concise before/after audit record the result;
- all changed files and any remaining known issues are listed.

## 15. Change governance

When Home design changes, update this document first or in the same change. Record:
- token changed;
- old/new value;
- reason;
- affected components/pages;
- responsive, theme and language impact.

When a page requires a legitimate exception, document the reason rather than silently forking the system.
