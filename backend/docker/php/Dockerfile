FROM php:8.3-fpm-alpine

RUN apk add --no-cache bash git unzip libpq-dev icu-dev oniguruma-dev linux-headers \
    && docker-php-ext-install pdo_pgsql intl mbstring opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock* ./
RUN composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev || true

COPY . .

RUN composer install --no-interaction --prefer-dist --optimize-autoloader

CMD ["php-fpm"]
