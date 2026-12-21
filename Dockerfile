FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libonig-dev \
    libsqlite3-dev \
    && docker-php-ext-install mbstring pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./

RUN composer install --no-interaction \
    --prefer-dist \
    --optimize-autoloader

COPY . .

RUN mkdir -p storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    database \
    && chmod -R ug+rwX storage bootstrap/cache database

EXPOSE 8000

CMD ["php", "artisan", "serve", \
     "--host=0.0.0.0", "--port=8000"]