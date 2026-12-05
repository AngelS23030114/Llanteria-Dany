
FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libxml2-dev libicu-dev \
    && docker-php-ext-install pdo_mysql mbstring bcmath zip intl dom xml \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction

RUN chmod -R 775 storage bootstrap/cache

EXPOSE 10000

CMD php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
