#!/bin/bash
# Turns a Laravel app with Backpack into one with the add-on, companies and two people. setup.sh <app>
set -e
HERE=$(cd "$(dirname "$0")" && pwd)
cd "$1"
composer require --no-interaction --no-progress -W automatio/backpack-automatio:1.0.0
cp -r "$HERE"/app/. app/
cp "$HERE"/migrations/* database/migrations/
grep -q company routes/backpack/custom.php || sed -i "s#// custom admin routes#Route::crud('company', 'CompanyCrudController');#" routes/backpack/custom.php
for line in APP_URL="${SITE:-http://127.0.0.1:8080}" AUTOMATIO_API_KEY=test-key CACHE_STORE=file SESSION_DRIVER=file; do
  sed -i "/^${line%%=*}=/d" .env
  echo "$line" >> .env
done
[ -e public/storage ] || php artisan storage:link
php artisan migrate:fresh --force
