#!/bin/sh
set -e

cd /var/www/html

# storage/app is a volume, so its folders may be missing on the first start
mkdir -p storage/app/public storage/app/private

php artisan storage:link --force
php artisan migrate --force
php artisan optimize

chown -R www-data:www-data storage bootstrap/cache

exec /usr/bin/supervisord -n -c /etc/supervisor/supervisord.conf
