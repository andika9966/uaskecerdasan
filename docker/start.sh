#!/bin/sh
set -u

cd /var/www/html
PORT="${PORT:-10000}"
sed -i "s/Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/sibersmart.conf

# Migration failure must not stop the web server (healthcheck /up needs it).
php artisan migrate --force --seed || echo "WARNING: migrate failed, starting server anyway"
exec apache2-foreground
