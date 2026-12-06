FROM php:8.4-apache

# PDO MySQL + production php.ini
RUN docker-php-ext-install pdo_mysql \
 && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && a2enmod headers

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini "$PHP_INI_DIR/conf.d/zz-bayt.ini"
COPY docker/entrypoint.sh /usr/local/bin/bayt-entrypoint

WORKDIR /var/www/html
COPY . .
RUN chmod +x /usr/local/bin/bayt-entrypoint \
 && mkdir -p storage/logs && chown -R www-data:www-data storage

EXPOSE 80
ENTRYPOINT ["bayt-entrypoint"]
CMD ["apache2-foreground"]
