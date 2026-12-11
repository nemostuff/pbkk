#!/bin/sh
set -eu

PORT="${PORT:-80}"
sed -ri "s/^Listen [0-9]+$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

for directory in cache debugbar logs session uploads; do
    mkdir -p "writable/$directory"
done
chown -R www-data:www-data writable

attempt=0
until php spark migrate --all; do
    attempt=$((attempt + 1))
    if [ "$attempt" -ge 12 ]; then
        exit 1
    fi
    sleep 3
done

if [ -n "${HOCHA_ADMIN_EMAIL:-}" ]; then
    php spark hocha:admin
fi
exec apache2-foreground
