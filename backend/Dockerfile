# --- Image backend Talentia : PHP 8.4 (php-fpm) + nginx + supervisor ---
# Un seul conteneur autonome, adapté au déploiement (Render, Railway, VPS).
FROM php:8.4-fpm-alpine

# Dépendances système + extensions PHP nécessaires à Laravel + PostgreSQL.
RUN apk add --no-cache \
        nginx \
        supervisor \
        bash \
        postgresql-dev \
        libzip-dev \
        icu-dev \
        oniguruma-dev \
    && docker-php-ext-install \
        pdo \
        pdo_pgsql \
        pgsql \
        bcmath \
        intl \
        zip \
        opcache

# Composer (depuis l'image officielle).
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Installation des dépendances PHP (couche cache séparée du code).
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

# Code applicatif.
COPY . .
RUN composer dump-autoload --optimize --no-dev

# Configs nginx / supervisor / entrypoint.
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisord.conf
COPY docker/backend-entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh \
    && mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisord.conf"]
