FROM php:8.2-fpm

# Installer dépendances système
RUN apt-get update && apt-get install -y \
    git unzip curl zip libonig-dev libxml2-dev libzip-dev \
    && docker-php-ext-install pdo_mysql mbstring xml zip \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /var/www/html

# Copier composer.json + composer.lock pour optimiser le cache
COPY composer.json composer.lock ./

# Installer les dépendances sans exécuter les scripts post-install
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

# Copier tout le projet
COPY . .

# Exécuter maintenant les scripts artisan
RUN php artisan package:discover

# Droits pour storage et cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 8000

CMD php artisan serve --host=0.0.0.0 --port=8000
