param(
    [switch]$TestOnly
)

Set-StrictMode -Version Latest
$ErrorActionPreference = "Stop"

$projectRoot = Split-Path -Parent $PSScriptRoot
$candidates = @()

$phpFromPath = Get-Command php -ErrorAction SilentlyContinue
if ($phpFromPath) {
    $candidates += $phpFromPath.Source
}

$commonPaths = @(
    "C:\xxampp\php\php.exe",
    "C:\xampp\php\php.exe"
)

foreach ($path in $commonPaths) {
    if (Test-Path $path) {
        $candidates += $path
    }
}

if (Test-Path "C:\laragon\bin\php") {
    $laragonPhp = Get-ChildItem "C:\laragon\bin\php" -Directory |
        Sort-Object Name -Descending |
        ForEach-Object { Join-Path $_.FullName "php.exe" } |
        Where-Object { Test-Path $_ }

    $candidates += $laragonPhp
}

$phpExe = $candidates | Select-Object -First 1

if (-not $phpExe) {
    Write-Error "No php.exe found. Add PHP to PATH or install it in C:\xxampp\php, C:\xampp\php, or C:\laragon\bin\php."
}

Write-Host "Using PHP:" $phpExe
Write-Host "Serving project from:" $projectRoot

if ($TestOnly) {
    exit 0
}

& $phpExe -S localhost:8000 -t $projectRoot
