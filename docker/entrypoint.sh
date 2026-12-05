#!/usr/bin/env bash
set -e

cd /var/www/html

# Buat folder runtime Laravel jika belum ada
mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    database

# Pastikan database SQLite ada
if [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
fi

# Pastikan APP_KEY tersedia dan valid
if [ -z "$APP_KEY" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

# Set permission agar Apache (www-data) bisa menulis ke storage, cache, dan SQLite
chown -R www-data:www-data storage bootstrap/cache database
chmod -R 775 storage bootstrap/cache database

# Konfigurasi port Apache sesuai environment variable PORT dari Render
PORT_TO_USE="${PORT:-10000}"
sed -i "s/Listen 80/Listen ${PORT_TO_USE}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT_TO_USE}>/g" /etc/apache2/sites-available/000-default.conf

# Clear cache & jalankan migrasi yang belum masuk
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan migrate --force

exec apache2-foreground
