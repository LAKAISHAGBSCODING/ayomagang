#!/usr/bin/env bash
# Pasang atau perbarui ayomagang di hosting. Aman dijalankan berkali-kali.
set -euo pipefail
cd "$(dirname "$0")"

[ -f .env ] || { echo "Buat file .env dulu: cp .env.example .env"; exit 1; }

composer install --no-dev --optimize-autoloader --no-interaction
grep -q '^APP_KEY=base64:' .env || php artisan key:generate --force
php artisan optimize:clear
php artisan migrate --force
php artisan optimize

echo "Selesai."
