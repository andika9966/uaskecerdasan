#!/bin/sh
set -eu

cd /var/www/html
php artisan migrate --force --seed
exec apache2-foreground
