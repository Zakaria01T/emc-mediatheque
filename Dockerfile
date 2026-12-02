FROM php:8.3-cli AS deps
RUN apt-get update && apt-get install -y --no-install-recommends libicu-dev libzip-dev libonig-dev git unzip \
    && docker-php-ext-install pdo_mysql intl mbstring zip \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /app
COPY . .
RUN composer config platform.php 8.3.0 \
    && composer install --no-interaction --no-progress --prefer-dist --no-scripts

FROM php:8.3-apache
RUN apt-get update && apt-get install -y --no-install-recommends libicu-dev libonig-dev \
    && docker-php-ext-install pdo_mysql intl mbstring \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf
WORKDIR /var/www/html
COPY . .
COPY --from=deps /app/vendor ./vendor
COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint \
    && mkdir -p var/cache var/log \
    && chown -R www-data:www-data var
EXPOSE 80
ENTRYPOINT ["entrypoint"]
CMD ["apache2-foreground"]
