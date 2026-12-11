FROM composer:2 AS composer
FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends ca-certificates libicu-dev libonig-dev unzip \
    && docker-php-ext-install intl mbstring mysqli \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY --from=composer /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

COPY . .
RUN COMPOSER_ALLOW_SUPERUSER=1 composer dump-autoload --optimize --no-dev
COPY deploy/apache.conf /etc/apache2/sites-available/000-default.conf
COPY deploy/upload.ini /usr/local/etc/php/conf.d/hocha.ini
RUN chmod +x deploy/start.sh

ENV CI_ENVIRONMENT=production
EXPOSE 80
CMD ["./deploy/start.sh"]
