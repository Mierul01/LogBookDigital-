#!/bin/sh
# Start the live demo: fresh sample data on every boot, then serve the app.
set -e

if [ -z "$APP_KEY" ]; then
    APP_KEY="base64:$(head -c 32 /dev/urandom | base64)"
    export APP_KEY
fi
if [ -n "$RENDER_EXTERNAL_URL" ] && [ -z "$APP_URL" ]; then
    export APP_URL="$RENDER_EXTERNAL_URL"
fi

touch "$DB_DATABASE"
php artisan migrate:fresh --force --seed --seeder=DemoSeeder
php artisan config:cache
php artisan route:cache
php artisan view:cache

# PHP's own server keeps the environment (artisan serve drops most of it).
export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-4}"
cd public
exec php -S "0.0.0.0:${PORT:-8080}" ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
