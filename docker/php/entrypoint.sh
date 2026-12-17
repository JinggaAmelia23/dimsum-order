#!/bin/sh
# Dijalankan setiap container aplikasi start, sebelum PHP-FPM.
# Container database sudah dipastikan healthy oleh depends_on.
set -e

cd /var/www/html

if [ -z "$APP_KEY" ]; then
  echo "[entrypoint] ERROR: APP_KEY belum diisi di docker/env/app.env" >&2
  exit 1
fi

echo "[entrypoint] Menjalankan migration..."
php artisan migrate --force

echo "[entrypoint] Menjalankan seeder menu (tidak menimpa data yang sudah ada)..."
php artisan db:seed --force

echo "[entrypoint] Membuat cache konfigurasi, route, dan view..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# file cache dibuat oleh root, kembalikan ke www-data
chown -R www-data:www-data storage bootstrap/cache

echo "[entrypoint] Siap. Menjalankan: $*"
exec "$@"
