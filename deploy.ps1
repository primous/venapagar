# Deploy VenaPagar to Hostinger (https://venapagar.com)
# Usage: .\deploy.ps1            (requires committed + pushed code)
#        .\deploy.ps1 -SkipBuild (skip npm build/upload when front-end unchanged)
param([switch]$SkipBuild)

$ErrorActionPreference = 'Stop'
$Server = 'u350689833@72.60.93.175'
$Port = '65002'
$Remote = 'domains/venapagar.com/venapagar'
Set-Location $PSScriptRoot

function Invoke-Native([string]$Exe, [string[]]$ArgList) {
    & $Exe @ArgList
    if ($LASTEXITCODE -ne 0) { throw "$Exe a echoue (code $LASTEXITCODE)" }
}

# 1. Code must be committed and pushed: the server pulls from GitHub.
if (git status --porcelain) { throw 'Modifications non committees. Faites git commit avant de deployer.' }
Invoke-Native git @('fetch', '--quiet', 'origin')
$local = git rev-parse HEAD
$remoteHead = git rev-parse origin/main
if ($local -ne $remoteHead) { throw 'HEAD different de origin/main. Faites git push avant de deployer.' }

# 2. Build front-end locally (no Node on Hostinger) and upload it.
if (-not $SkipBuild) {
    Write-Host '==> npm run build' -ForegroundColor Cyan
    Invoke-Native npm @('run', 'build')
    Write-Host '==> Upload public/build' -ForegroundColor Cyan
    Invoke-Native ssh @('-p', $Port, $Server, "rm -rf $Remote/public/build_new")
    Invoke-Native scp @('-q', '-P', $Port, '-r', 'public/build', "${Server}:$Remote/public/build_new")
    Invoke-Native ssh @('-p', $Port, $Server, "cd $Remote/public && rm -rf build_old && (mv build build_old || true) && mv build_new build && rm -rf build_old")
}

# 3. Pull, install, migrate and cache on the server.
Write-Host '==> Deploiement serveur' -ForegroundColor Cyan
Invoke-Native ssh @('-p', $Port, $Server, "cd $Remote && git fetch --quiet origin main && git reset --hard --quiet origin/main && git log -1 --oneline && bash scripts/server-deploy.sh")

$code = (Invoke-WebRequest -Uri 'https://venapagar.com/' -UseBasicParsing -MaximumRedirection 0).StatusCode
Write-Host "==> https://venapagar.com repond $code" -ForegroundColor Green
