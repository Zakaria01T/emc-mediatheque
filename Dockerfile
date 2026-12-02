FROM composer:2 AS composer
FROM php:8.3-apache

RUN apt-get update && apt-get install -y --no-install-recommends libicu-dev libonig-dev unzip \
    && docker-php-ext-install pdo_mysql intl mbstring \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
COPY . .
RUN --mount=type=cache,target=/root/.cache/composer composer install --no-interaction --no-progress --prefer-dist --no-scripts
RUN mkdir -p var/cache var/log public/bundles \
    && chown -R www-data:www-data var public/bundles

COPY docker/site.conf /etc/apache2/sites-available/000-default.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint
EXPOSE 80
ENTRYPOINT ["entrypoint"]
CMD ["apache2-foreground"]
