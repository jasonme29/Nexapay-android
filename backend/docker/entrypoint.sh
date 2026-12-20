#!/bin/sh
set -eu

cd /var/www/html

if [ "${APP_ENV:-production}" = "production" ] && [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY is required. Generate a key and set it in backend/.env.docker." >&2
    exit 1
fi

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force
fi

if [ "${CACHE_CONFIG:-true}" = "true" ]; then
    php artisan config:cache
fi

exec "$@"
