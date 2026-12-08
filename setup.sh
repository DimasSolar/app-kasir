#!/usr/bin/env bash
# Run once inside the app-kasir repo folder: installs a fresh Laravel and overlays this app on top.
set -e
command -v composer >/dev/null || { echo "Composer is required"; exit 1; }
TMP=$(mktemp -d)
composer create-project laravel/laravel "$TMP/laravel" --prefer-dist
rsync -a --ignore-existing --exclude=.git "$TMP/laravel/" ./
echo "Done. Next: edit .env (DB settings), then: php artisan migrate --seed && php artisan serve"
