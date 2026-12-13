FROM dunglas/frankenphp:php8.4-alpine

RUN install-php-extensions pdo_mysql pdo_pgsql mbstring zip exif pcntl bcmath opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

COPY . .
RUN composer dump-autoload --optimize

COPY Caddyfile /etc/caddy/Caddyfile

RUN chown -R www-data:www-data /app/storage /app/bootstrap/cache
