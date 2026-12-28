# Donut Design — Technical SEO Audit

This read-only utility requests the site's public URLs and writes a local HTML + JSON report. It does not change WordPress content, settings, or files.

## Windows / LocalWP

From PowerShell:

```powershell
$repo = "C:\Users\a.khalouei\Documents\wp-donutdesign-audit-layout"
cd $repo
powershell -ExecutionPolicy Bypass -File ".\tools\run-seo-audit.ps1"
```

Optional parameters:

```powershell
powershell -ExecutionPolicy Bypass -File ".\tools\run-seo-audit.ps1" -Url "http://donutdesign-sync.local" -MaxPages 250
```

If automatic PHP discovery fails, pass the LocalWP PHP CLI executable:

```powershell
powershell -ExecutionPolicy Bypass -File ".\tools\run-seo-audit.ps1" -PhpExe "C:\path\to\php.exe"
```

The PHP CLI needs the `dom` and `simplexml` extensions. The script uses cURL when available and otherwise PHP URL streams.

## Output

The runner writes these files in the repository root:

- `seo-audit.html` — human-readable report
- `seo-audit.json` — machine-readable findings

Share both reports for review, or just the JSON if you prefer.

## Checks

- Sitemap discovery (WordPress core sitemap or common SEO-plugin sitemap index)
- robots.txt availability and a broad site-wide Disallow rule
- HTTP response status for sitemap URLs
- Title and meta description presence / length
- Canonical presence and same-site destination
- H1 count
- hreflang alternates
- Open Graph title, description and image
- JSON-LD parse validity and detected schema types
- Missing image alt attributes
- Duplicate titles, descriptions and canonical URLs across audited pages
- noindex directives

The script is a screening tool, not a Google ranking score. Length thresholds are review prompts, not hard Google limits. Decorative images may intentionally have empty alt text. Runtime results must be interpreted in the context of Polylang and any active SEO plugin. Performance / Core Web Vitals, redirect chains, rendered JavaScript behavior, and Google Search Console indexing are separate checks.
