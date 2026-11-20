# syntax=docker/dockerfile:1
# PurlStudios production image.
# One image, three run modes (web / reverb / worker) selected by the Fly process command.

############################################
# Stage 1 — Vite asset build
############################################
FROM node:20-alpine AS assets
WORKDIR /build
COPY package.json package-lock.json ./
RUN npm ci
COPY vite.config.js ./
COPY resources ./resources
# Vite inlines import.meta.env.VITE_* at BUILD time, so these must exist HERE.
# Putting them in fly.toml does nothing for the bundle - that is runtime only.
# They are public, client-side values by design (the Reverb app key is sent to
# browsers), so baking them into the image is expected, not a secret leak.
# Supply the key at deploy time once the Reverb app exists:
#   flyctl deploy --config fly.web.toml --build-arg VITE_REVERB_APP_KEY=<key>
ARG VITE_REVERB_APP_KEY=""
ARG VITE_REVERB_HOST="ws.purlstudios.com"
ARG VITE_REVERB_PORT="443"
ARG VITE_REVERB_SCHEME="https"
ENV VITE_REVERB_APP_KEY=$VITE_REVERB_APP_KEY \
    VITE_REVERB_HOST=$VITE_REVERB_HOST \
    VITE_REVERB_PORT=$VITE_REVERB_PORT \
    VITE_REVERB_SCHEME=$VITE_REVERB_SCHEME
RUN npm run build

############################################
# Stage 2 — Composer dependencies
############################################
# Pinned to PHP 8.2 (matching the production stage below) instead of the
# floating `composer:2` base image. composer:2's bundled PHP version drifts
# over time (it recently moved to 8.6), which breaks platform-requirement
# resolution for dependencies capped at PHP 8.4/8.5 (e.g. sabberworm/php-css-parser,
# nette/utils via barryvdh/laravel-dompdf). Pinning both stages to the same
# PHP version keeps composer install resolving against what actually ships.
FROM php:8.2-cli-alpine AS vendor
ENV COMPOSER_ALLOW_SUPERUSER=1
WORKDIR /app
# Grab only the composer binary from the official composer image; do not use
# that image as the base, since its PHP version is what was floating above.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction
COPY . .
# Recreate the runtime dirs Laravel resolves with realpath() at boot, then dump
# the autoloader WITHOUT scripts: package:discover is deferred to the entrypoint,
# where APP_KEY and the rest of the environment actually exist.
RUN mkdir -p storage/framework/cache/data storage/framework/sessions \
      storage/framework/views storage/framework/testing storage/logs bootstrap/cache \
 && composer dump-autoload --optimize --no-dev --classmap-authoritative --no-scripts

############################################
# Stage 3 — Production runtime
############################################
FROM php:8.2-fpm-alpine AS production

# $PHPIZE_DEPS (autoconf, gcc, make, ...) is set by the official PHP image and is
# REQUIRED for `pecl install` to compile anything - without it the redis build
# fails on a missing phpize/autoconf. It is removed again in the same layer so
# the toolchain never ships in the final image.
RUN apk add --no-cache \
      nginx supervisor bash postgresql-dev icu-dev libzip-dev \
      freetype-dev libjpeg-turbo-dev libpng-dev oniguruma-dev linux-headers \
      $PHPIZE_DEPS \
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install -j"$(nproc)" \
      pdo_pgsql pgsql bcmath pcntl intl zip gd opcache \
 && pecl install redis \
 && docker-php-ext-enable redis \
 && apk del --no-network linux-headers $PHPIZE_DEPS \
 && rm -rf /tmp/pear /usr/share/man

WORKDIR /var/www/html

COPY --from=vendor /app/vendor ./vendor
COPY . .
COPY --from=assets /build/public/build ./public/build

COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisord.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-production.ini
COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint

# NOTE: every path below is written out in full on purpose. Alpine runs RUN via
# busybox sh, which does NOT support brace expansion - `{cache/data,sessions}`
# would be created as one literal directory and Laravel would then fail with
# "Please provide a valid cache path."
#
# The image must never contain an .env or any secret. Fly injects env at runtime.
RUN rm -f .env .env.* \
 && rm -rf storage/app/*backup* storage/debugbar/* storage/logs/* tests \
 && mkdir -p \
      storage/framework/cache/data \
      storage/framework/sessions \
      storage/framework/views \
      storage/framework/testing \
      storage/logs \
      bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache \
 && chmod -R ug+rwX storage bootstrap/cache

# Separate instruction on purpose. Appending `|| true` to the chain above would
# swallow a failure from ANY command in it (shellcheck SC2015) and ship an image
# with broken storage permissions that only fails at runtime. Creating the dirs
# first means this cannot fail, so no error suppression is needed at all.
RUN mkdir -p /var/lib/nginx/tmp /var/log/nginx \
 && chown -R www-data:www-data /var/lib/nginx /var/log/nginx

EXPOSE 8080
ENTRYPOINT ["entrypoint"]
CMD ["web"]