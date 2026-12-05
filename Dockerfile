# Imagen oficial de PHP 8.3 (la misma versión que usas en Laragon)
FROM php:8.3-cli

# Extensiones que necesita Laravel con PostgreSQL (la base de datos gratuita de Render)
RUN apt-get update && apt-get install -y --no-install-recommends git unzip libpq-dev libzip-dev \
    && docker-php-ext-install pdo_pgsql pgsql zip bcmath \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Primero solo composer.json y composer.lock (así Docker reutiliza las dependencias si no cambian)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --prefer-dist

# Después el resto del proyecto
COPY . .
RUN composer dump-autoload --optimize --no-dev \
    && chmod -R 775 storage bootstrap/cache

# Varios procesos para atender peticiones al mismo tiempo
ENV PHP_CLI_SERVER_WORKERS=4

EXPOSE 10000

CMD ["sh", "scripts/start.sh"]
