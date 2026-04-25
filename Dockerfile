FROM php:8.5-apache-bookworm

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf

COPY docker/entrypoint.sh /usr/local/bin/php-tracking-pixel-entrypoint.sh
RUN chmod +x /usr/local/bin/php-tracking-pixel-entrypoint.sh

COPY . .

RUN composer install --no-interaction --no-ansi --prefer-dist --no-dev

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/php-tracking-pixel-entrypoint.sh"]
CMD ["apache2-foreground"]
