#!/bin/bash
set -e

cd /app

echo "Installing Composer dependencies..."
composer install --no-interaction --prefer-dist

echo "Setting up environment..."
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate
fi

echo "Installing NPM dependencies..."
npm install

echo "Building frontend assets..."
npm run dev

echo "Running database migrations..."
php artisan migrate --force

echo ""
echo "========================================="
echo "Bootstrap complete!"
echo "========================================="
echo ""
echo "Application is available at: http://localhost:8090"
echo ""
echo "To run tests:"
echo "  docker compose exec app php artisan migrate:refresh && docker compose exec app ./vendor/bin/phpunit tests"
echo ""
