# Web element of the FillMyTank Laravel backend, deployed on Dokploy as its
# own application. Serves HTTP via `php artisan serve`; Dokploy's Traefik
# reverse-proxies to this container's port 8000 (no Apache/Nginx needed).
# Build context is the repository root; Dockerfile path in Dokploy:
# docker/app/Dockerfile.
FROM php:8.4-cli

# https://github.com/mlocati/docker-php-extension-installer
ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN chmod +x /usr/local/bin/install-php-extensions \
    && install-php-extensions pdo_pgsql pgsql redis intl zip gd bcmath pcntl opcache \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /var/www/html

# Install dependencies first so this layer is cached while only application
# code changes. Package auto-discovery scripts (ide-helper, etc.) need a
# booted app with DB/APP_KEY that isn't available at build time, so scripts
# are skipped here and package:discover is run explicitly below instead.
COPY backend/composer.json backend/composer.lock ./
RUN composer install --no-dev --no-scripts --no-interaction --prefer-dist --optimize-autoloader

COPY backend/ .
RUN composer dump-autoload --optimize --no-dev \
    && php artisan package:discover --no-interaction --ansi

COPY docker/app/php.ini /usr/local/etc/php/conf.d/zz-app.ini
COPY docker/app/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh \
    && chown -R www-data:www-data storage bootstrap/cache

USER www-data

EXPOSE 8000

ENTRYPOINT ["entrypoint.sh"]
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
