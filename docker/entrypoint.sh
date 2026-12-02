#!/bin/sh
set -e
cd /var/www/html

# SQLite-bestand leeft in het volume /data zodat het bewaard blijft
mkdir -p /data/storage
touch /data/database.sqlite
chown -R www-data:www-data /data

php artisan migrate --force
php artisan storage:link 2>/dev/null || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache
exec "$@"
