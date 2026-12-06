#!/bin/sh
set -e

# Render memberikan port lewat variabel PORT (default 10000)
PORT="${PORT:-10000}"
sed -ri "s/^Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

cd /var/www/html

if [ -z "$APP_KEY" ]; then
    echo "ERROR: APP_KEY belum diisi di Environment Render." >&2
    exit 1
fi

echo ">> Menjalankan migrasi database..."
php artisan migrate --force

echo ">> Membuat cache konfigurasi, route, dan view..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache

echo ">> Aplikasi berjalan di port ${PORT}"
exec apache2-foreground