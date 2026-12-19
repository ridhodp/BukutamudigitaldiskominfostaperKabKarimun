FROM php:8.2-apache

RUN docker-php-ext-install mysqli \
    && apt-get update && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && a2enmod rewrite \
    && printf '<Directory /var/www/html>\n    AllowOverride All\n</Directory>\n' > /etc/apache2/conf-enabled/allow-override.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --no-interaction --optimize-autoloader \
    && chown -R www-data:www-data uploads img \
    && chmod +x deploy/entrypoint.sh

CMD ["deploy/entrypoint.sh"]
