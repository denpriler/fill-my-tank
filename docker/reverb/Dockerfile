# WebSocket (Reverb) element of the FillMyTank Laravel backend, deployed on
# Dokploy as its own application, running the same codebase as docker/app
# but serving Reverb's WebSocket server instead of HTTP. Build context is
# the repository root; Dockerfile path in Dokploy: docker/reverb/Dockerfile.
FROM php:8.4-cli

# https://github.com/mlocati/docker-php-extension-installer
ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN chmod +x /usr/local/bin/install-php-extensions \
    && install-php-extensions pdo_pgsql pgsql redis intl zip gd bcmath pcntl opcache \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /var/www/html

# See docker/app/Dockerfile for why scripts are skipped here and
# package:discover is run explicitly instead.
COPY backend/composer.json backend/composer.lock ./
RUN composer install --no-dev --no-scripts --no-interaction --prefer-dist --optimize-autoloader

COPY backend/ .
RUN composer dump-autoload --optimize --no-dev \
    && php artisan package:discover --no-interaction --ansi

COPY docker/reverb/php.ini /usr/local/etc/php/conf.d/zz-app.ini
COPY docker/reverb/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh \
    && chown -R www-data:www-data storage bootstrap/cache

USER www-data

EXPOSE 8080

ENTRYPOINT ["entrypoint.sh"]
CMD ["php", "artisan", "reverb:start", "--host=0.0.0.0", "--port=8080"]
