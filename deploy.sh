#!/usr/bin/env bash
set -euo pipefail

echo "==> PsikoNusa VPS Deployment Script"

if [ ! -f .env ]; then
    cp .env.example .env
    echo "Created .env from .env.example. Please fill DB, Redis, S3, Midtrans/Xendit & Fonnte keys!"
fi

composer install --no-dev --optimize-autoloader --no-interaction
npm ci && npm run build

php artisan key:generate --force --no-interaction || true
php artisan migrate --force
php artisan db:seed --force

php artisan storage:link || true
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart

chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

echo "==> Deployment complete! Remember to verify Supervisor & Cron (* * * * * php artisan schedule:run)."
