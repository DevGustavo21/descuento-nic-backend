# Slim multi-stage build for Reverhost free tier (max image 1024 MB, 256 MB RAM).

FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
      --no-dev \
      --no-scripts \
      --no-interaction \
      --prefer-dist \
      --optimize-autoloader \
      --ignore-platform-reqs

FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json* ./
# vite lives in devDependencies — need full install for the asset build
RUN if [ -f package-lock.json ]; then npm ci; else npm install; fi
COPY vite.config.* tsconfig.* postcss.config.* tailwind.config.* ./
COPY resources ./resources
COPY public ./public
RUN npm run build && rm -rf node_modules

FROM php:8.4-cli-alpine AS app
WORKDIR /app

RUN apk add --no-cache \
      ca-certificates icu-libs libpq libzip libpng libjpeg-turbo freetype \
    && update-ca-certificates \
    && apk add --no-cache --virtual .build-deps \
      $PHPIZE_DEPS icu-dev postgresql-dev libzip-dev libpng-dev libjpeg-turbo-dev freetype-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) pdo_pgsql pdo_mysql zip intl bcmath gd \
    && apk del .build-deps \
    && rm -rf /tmp/* /var/cache/apk/*

COPY --from=vendor /app/vendor ./vendor
COPY . .
COPY --from=assets /app/public/build ./public/build

RUN mkdir -p \
      storage/framework/cache/data \
      storage/framework/sessions \
      storage/framework/views \
      storage/logs \
      bootstrap/cache \
      public/logos \
    && php artisan package:discover --ansi || true \
    && chmod -R 775 storage bootstrap/cache \
    && rm -rf \
      tests \
      .git \
      node_modules \
      deploy \
      phpunit.xml* \
      README.md \
      *.md

# Reverhost Postgres uses TLS verify; alpine has no ~/.postgresql/root.crt by default
ENV PORT=3000 \
    PHP_CLI_SERVER_WORKERS=1 \
    LOG_CHANNEL=stderr \
    APP_ENV=production \
    PGSSLROOTCERT=system

EXPOSE 3000

CMD ["sh", "-c", "php artisan config:clear || true; php artisan storage:link || true; php artisan migrate --force; php artisan descuentonic:purge-demo --force || true; if [ \"$SEED_ON_DEPLOY\" = \"true\" ]; then php artisan db:seed --force || true; fi; php artisan config:cache; php artisan route:cache || true; php artisan view:cache || true; exec php artisan serve --host=0.0.0.0 --port=$PORT"]
