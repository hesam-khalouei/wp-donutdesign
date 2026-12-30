$ErrorActionPreference = "Stop"

$branch = "audit/home-foundation-2026-12-26"
$repo = "C:\Users\a.khalouei\Documents\wp-donutdesign-audit-layout"
$theme = "$repo\wp-content\themes\donut-design"
$preview = "C:\Users\a.khalouei\Local Sites\donutdesign-sync\app\public\wp-content\themes\donut-design-audit-preview"

Write-Host "`n[1/5] Checking repository and branch..." -ForegroundColor Cyan
if (-not (Test-Path "$repo\.git")) { throw "Audit repository not found: $repo" }
git -C $repo fetch origin
git -C $repo checkout $branch
git -C $repo pull --ff-only origin $branch
$commit = git -C $repo rev-parse --short HEAD
Write-Host "Audit branch commit: $commit" -ForegroundColor Green

Write-Host "`n[2/5] Building theme assets..." -ForegroundColor Cyan
npm --prefix $theme run build
if ($LASTEXITCODE -ne 0) { throw "Vite build failed." }

Write-Host "`n[3/5] Syncing source theme to LocalWP preview..." -ForegroundColor Cyan
robocopy $theme $preview /MIR /XD node_modules
if ($LASTEXITCODE -ge 8) { throw "Robocopy failed with exit code $LASTEXITCODE." }

Write-Host "`n[4/5] Marking preview theme distinctly in WordPress..." -ForegroundColor Cyan
$previewStyle = Join-Path $preview "style.css"
if (-not (Test-Path $previewStyle)) { throw "Preview style.css not found: $previewStyle" }
$styleText = Get-Content $previewStyle -Raw
$styleText = $styleText -replace '(?m)^Theme Name:.*$', 'Theme Name: Donut Design - Audit Preview'
$utf8NoBom = New-Object System.Text.UTF8Encoding($false)
[System.IO.File]::WriteAllText($previewStyle, $styleText, $utf8NoBom)

Write-Host "`n[5/5] Verifying preview files..." -ForegroundColor Cyan
$previewHeader = Get-Content (Join-Path $preview "header.php") -Raw
$previewFooter = Get-Content (Join-Path $preview "footer.php") -Raw
if ($previewHeader -notmatch "contact") { Write-Warning "Contact text not found in preview header.php" }
if ($previewFooter -notmatch "footer_contact") { Write-Warning "Footer contact link variable not found in preview footer.php" }
Write-Host "Sync finished. Source commit: $commit" -ForegroundColor Green
Write-Host "In WordPress Appearance > Themes, activate Donut Design - Audit Preview. Folder: donut-design-audit-preview." -ForegroundColor Yellow
Write-Host "Then open http://donutdesign-sync.local/en/ and hard refresh with Ctrl+Shift+R." -ForegroundColor Yellow
