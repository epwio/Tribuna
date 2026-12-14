#!/bin/sh
set -eu
umask 077
if [ ! -s /data/key ]; then
    php -r 'echo "base64:".base64_encode(random_bytes(32));' > /data/key
fi
export APP_KEY="$(cat /data/key)"
touch "$DB_DATABASE"
php artisan migrate --force
if [ ! -f /data/seeded ]; then
    php artisan db:seed --force
    touch /data/seeded
fi
exec php -S 0.0.0.0:8000 -t public docker/router.php
