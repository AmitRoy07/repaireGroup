#!/bin/sh
set -eu
: "${DB_URL:?Neon connection required}"
: "${REPAIR_SECRET:?Render secret required}"
export APP_URL="${RENDER_EXTERNAL_URL:?Render URL required}"
export SERVER_NAME=":${PORT:-10000}"
export APP_KEY="$(php -r 'echo "base64:".base64_encode(hash("sha256", getenv("REPAIR_SECRET"), true));')"
php artisan migrate --force
if [ "$APP_ENV" = demo ]; then
    php artisan db:seed --force
fi
php artisan config:cache
php artisan route:cache
php artisan view:cache
exec /usr/local/bin/frankenphp-unprivileged run --config /etc/caddy/Caddyfile --adapter caddyfile
