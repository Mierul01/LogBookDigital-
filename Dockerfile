# Live demo image (Render, Railway or any Docker host). Runs the real Laravel app
# in demo mode with SQLite; the sample data is rebuilt every time the container starts.

FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-scripts --no-autoloader --ignore-platform-req=ext-gd

FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY --from=vendor /app/vendor ./vendor
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

FROM php:8.3-cli-bookworm
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpng-dev libsqlite3-dev \
    && docker-php-ext-install gd \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www
COPY . .
COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build
RUN composer dump-autoload --optimize --no-interaction \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chmod +x docker/start.sh

ENV APP_NAME="Digital LogBook+" \
    APP_ENV=production \
    APP_DEBUG=false \
    DEMO_MODE=true \
    DB_CONNECTION=sqlite \
    DB_DATABASE=/var/www/database/demo.sqlite \
    SESSION_DRIVER=database \
    CACHE_STORE=database \
    QUEUE_CONNECTION=sync \
    MAIL_MAILER=log \
    LOG_CHANNEL=stderr \
    TRUSTED_PROXIES=* \
    PORT=8080

EXPOSE 8080
CMD ["docker/start.sh"]
