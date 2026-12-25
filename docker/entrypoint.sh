#!/bin/sh
set -e

cd /var/www/html

if [ ! -f .env ]; then
    cp .env.demo.example .env
fi

PORT="${PORT:-8080}"

if [ -z "${APP_KEY:-}" ]; then
    APP_KEY="$(php -r 'echo "base64:".base64_encode(random_bytes(32));')"
    export APP_KEY
fi

if [ -z "${APP_URL:-}" ]; then
    if [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
        APP_URL="$RENDER_EXTERNAL_URL"
    else
        APP_URL="http://localhost:$PORT"
    fi
    export APP_URL
fi

export APP_ENV="${APP_ENV:-production}"
export APP_DEBUG="${APP_DEBUG:-false}"
export APP_DEMO="${APP_DEMO:-true}"

php artisan config:clear >/dev/null 2>&1 || true
php artisan route:clear >/dev/null 2>&1 || true
php artisan view:clear >/dev/null 2>&1 || true
chmod -R 775 storage bootstrap/cache

exec php artisan serve --host=0.0.0.0 --port="$PORT" --workers=4
