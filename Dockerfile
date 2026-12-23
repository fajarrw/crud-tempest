FROM dunglas/frankenphp:1.13.5-php8.5

WORKDIR /app

RUN install-php-extensions pdo_mysql opcache intl zip

RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . .

RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

EXPOSE 3003

CMD ["frankenphp", "run", "--config", "/app/caddyfile"]
