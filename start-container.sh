#!/bin/bash
# Railway (Railpack) runs this instead of its default start script.
set -e

if [ -z "$APP_KEY" ]; then
    echo "APP_KEY is not set. Generate one with: php artisan key:generate --show" >&2
    exit 1
fi

# The build caches config without the service's variables; drop it before touching the database.
# Not optimize:clear: that also flushes Redis, which holds the running exam timers.
php artisan config:clear
php artisan migrate --force
php artisan app:bootstrap
php artisan storage:link --force
php artisan optimize

# Scheduler (exam reminders) and queue worker, restarted if they stop.
(while true; do php artisan schedule:work || true; sleep 5; done) &
(while true; do php artisan queue:work --tries=3 --timeout=60 --max-time=3600 || true; sleep 5; done) &

exec docker-php-entrypoint --config /Caddyfile --adapter caddyfile 2>&1
