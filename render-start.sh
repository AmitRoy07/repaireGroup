#!/bin/sh
set -eu
: "${DB_URL:?Neon connection required}"
: "${REPAIR_SECRET:?Render secret required}"
export APP_URL="${RENDER_EXTERNAL_URL:?Render URL required}"
export SERVER_NAME=":${PORT:-10000}"
export PGCONNECT_TIMEOUT="${PGCONNECT_TIMEOUT:-10}"
export APP_KEY="$(php -r 'echo "base64:".base64_encode(hash("sha256", getenv("REPAIR_SECRET"), true));')"
echo "Repair Group startup: running database migrations."
php artisan migrate --force
if [ "$APP_ENV" = demo ]; then
    echo "Repair Group startup: checking demo data."
    php artisan db:seed --force
fi
echo "Repair Group startup: caching application files."
php artisan config:cache
php artisan route:cache
php artisan view:cache
echo "Repair Group startup: launching the web server."
exec /usr/local/bin/frankenphp-unprivileged run --config /etc/caddy/Caddyfile --adapter caddyfile
