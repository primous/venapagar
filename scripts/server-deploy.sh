#!/usr/bin/env bash
# Runs ON the Hostinger server (called by deploy.ps1).
# Hostinger disables proc_open/exec, so composer scripts and storage:link are done by hand.
set -euo pipefail

APP_DIR="$HOME/domains/venapagar.com/venapagar"
cd "$APP_DIR"

echo "==> Maintenance mode"
php artisan down --retry=15 || true
trap 'php artisan up' EXIT

echo "==> git pull"
git fetch --quiet origin main
git reset --hard --quiet origin/main
git log -1 --oneline

echo "==> Composer"
composer install --no-dev --optimize-autoloader --no-interaction --no-scripts --quiet
php artisan package:discover --ansi > /dev/null

echo "==> Migrations"
php artisan migrate --force

echo "==> Assets & storage link"
php artisan filament:assets > /dev/null
[ -L public/storage ] || ln -s ../storage/app/public public/storage

echo "==> Cache"
php artisan optimize:clear > /dev/null
php artisan optimize > /dev/null

echo "==> Done"
