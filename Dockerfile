FROM php:8.4-cli-bookworm
RUN apt-get update && apt-get install -y --no-install-recommends \
    libicu-dev libzip-dev libpng-dev libsqlite3-dev unzip \
    && docker-php-ext-install -j2 intl zip gd pdo_sqlite bcmath \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /srv/tribuna
RUN mkdir /data && chown www-data:www-data /data /srv/tribuna
COPY --chown=www-data:www-data . .
USER www-data
ENV COMPOSER_HOME=/tmp/composer APP_ENV=local APP_DEBUG=false DB_CONNECTION=sqlite DB_DATABASE=/data/tribuna.sqlite
RUN composer install --prefer-dist --no-interaction --no-progress --optimize-autoloader \
    && php artisan l5-swagger:generate
EXPOSE 8000
ENTRYPOINT ["sh","docker/start.sh"]
