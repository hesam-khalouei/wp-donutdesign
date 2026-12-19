# Donut Design — Custom WordPress Theme

## Requirements
- WordPress 6.5+
- PHP 8.0+
- Polylang (recommended; configure Persian and English before first admin visit)

## Install
1. Back up the current local WordPress site.
2. Replace the existing `donut-design` theme folder with this folder, or upload it as a theme ZIP.
3. Activate **Donut Design** from Appearance → Themes.
4. Open the WordPress dashboard once. The theme creates starter pages (Home, About, Contact, Start a Project and Insights) if they do not already exist. If Polylang has Persian and English configured, it creates and pairs the language versions.
5. Visit Settings → Permalinks and save once if project/service archive URLs do not resolve.
6. Add your navigation menus under Appearance → Menus and assign Primary Menu / Footer Menu.

## Content management
- **Projects**: add a title, excerpt, featured image, body content, category and the project-specific fields. The gallery supports drag-and-drop ordering; the video field accepts an oEmbed-supported URL.
- **Services**: add a title, excerpt, featured image, body content and service-specific fields. For FAQs, enter one item per line in the format `Question | Answer`.
- **Insights**: publish regular WordPress Posts; the Insights page lists them automatically.
- **Contact**: form submissions are sent to the WordPress Administration Email (Settings → General). Configure SMTP for reliable delivery.

## Languages
Configure `fa_IR` (slug `fa`) and `en_US` (slug `en`) in Polylang, with Persian as the default. Keep language codes in directory URLs. The theme provides browser-language detection on the root URL for first-time visitors, avoids redirecting crawlers, and remembers manual language selection.

## Theme and build
The theme ships with a ready-to-use `dist/` folder. For development, run:

```bash
npm install
npm run build
```

Rebuild after changing source CSS or JavaScript. The current theme loads the generated `dist/` assets; a live Vite hot-reload bridge is not enabled. For production assets:

```bash
npm run build
```

The stack is Vite + Tailwind CSS v4 + vanilla JavaScript. Do not upload `node_modules/` to production.

## Before launch
- Replace starter copy and add real projects/services.
- Add the approved brand fonts and social links. The supplied SVG logo is already integrated in the header, footer and homepage artwork.
- Configure SMTP and test contact form delivery.
- Configure SEO plugin metadata, sitemap, canonical URLs and Search Console.
- Check Polylang translations, menus, `hreflang`, and both language versions.
- Remove development `noindex` only when the production site is ready to launch.
- Test accessibility, keyboard navigation, responsive layouts and Core Web Vitals.


## Brand assets

The supplied Donut Design SVG wordmark is integrated in the header and footer at `assets/images/donut-design-logo.svg`. A symbol-only derivative is used in the homepage artboard at `assets/images/donut-design-mark.svg`. The original wordmark geometry and brand orange (`#F16224`) are preserved.
