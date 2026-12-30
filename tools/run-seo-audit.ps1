param(
    [string]$Url = "http://donutdesign-sync.local",
    [int]$MaxPages = 150,
    [string]$PhpExe = "",
    [string]$Output = "seo-audit"
)
$ErrorActionPreference = "Stop"
$repo = "C:\Users\a.khalouei\Documents\wp-donutdesign-audit-layout"
$script = Join-Path $repo "tools\seo-audit.php"
if (-not (Test-Path $script)) { throw "Audit script not found: $script" }

if (-not $PhpExe) {
    $roots = @(
        (Join-Path $env:APPDATA "Local\lightning-services"),
        "C:\Program Files\Local\resources\extraResources\lightning-services",
        "C:\Program Files\Local\resources\lightning-services"
    ) | Where-Object { Test-Path $_ }
    $candidates = foreach ($root in $roots) {
        Get-ChildItem -Path $root -Filter php.exe -Recurse -ErrorAction SilentlyContinue
    }
    $candidate = $candidates | Where-Object { $_.FullName -match "php-[^\\]+\\bin\\win64\\php\.exe$" } | Sort-Object FullName -Descending | Select-Object -First 1
    if ($candidate) { $PhpExe = $candidate.FullName }
}
if (-not $PhpExe -or -not (Test-Path $PhpExe)) {
    throw "LocalWP PHP CLI was not found. Run again with -PhpExe 'C:\path\to\php.exe'."
}
Write-Host "Using PHP: $PhpExe"
Write-Host "Auditing: $Url"
Push-Location $repo
try {
    & $PhpExe $script "--url=$Url" "--max-pages=$MaxPages" "--output=$Output"
    if ($LASTEXITCODE -ne 0) { throw "SEO audit failed with exit code $LASTEXITCODE" }
    Write-Host "Open report: $(Join-Path $repo "$Output.html")"
} finally { Pop-Location }
