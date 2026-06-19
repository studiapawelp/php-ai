#!/bin/sh
set -e

cd /var/www/html

# Install PHP dependencies on first boot (vendor/ is not committed to git).
if [ ! -f vendor/autoload.php ]; then
    echo "[entrypoint] Installing composer dependencies..."
    composer install --no-interaction --prefer-dist --no-progress
fi

# Create the environment file from the example on first boot.
if [ ! -f .env ]; then
    echo "[entrypoint] Creating .env from .env.example..."
    cp .env.example .env
fi

# The project is bind-mounted from the host, where files are owned by root.
# Ensure Laravel's runtime directories are writable by the php-fpm worker.
chmod -R 777 storage bootstrap/cache 2>/dev/null || true

# Generate an application key if one has not been set yet.
if ! grep -q '^APP_KEY=base64:' .env; then
    echo "[entrypoint] Generating application key..."
    php artisan key:generate --force --no-interaction || true
fi

# Run database migrations (the app waits for a healthy MySQL via depends_on).
echo "[entrypoint] Running migrations..."
php artisan migrate --force --no-interaction || true

exec "$@"
