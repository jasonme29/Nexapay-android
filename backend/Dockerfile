FROM php:8.3-fpm-alpine

RUN apk add --no-cache icu-libs libzip libpq \
    && apk add --no-cache --virtual .build-deps \
        bash curl icu-dev libzip-dev postgresql-dev $PHPIZE_DEPS \
    && docker-php-ext-install -j"$(nproc)" bcmath intl opcache pcntl pdo_pgsql zip \
    && pecl install redis \
    && docker-php-ext-enable redis opcache \
    && apk del .build-deps

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html

COPY composer.json ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

COPY . .
RUN composer dump-autoload --no-dev --optimize \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwx storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/nexapay-entrypoint
RUN chmod +x /usr/local/bin/nexapay-entrypoint

EXPOSE 9000
ENTRYPOINT ["nexapay-entrypoint"]
CMD ["php-fpm", "-F"]
