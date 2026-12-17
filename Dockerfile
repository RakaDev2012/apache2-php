# syntax=docker/dockerfile:1
FROM php:8.5-apache

# Use PHP's production defaults, enable common Apache features, and add OPcache.
RUN set -eux; \
    mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"; \
    docker-php-ext-install -j"$(nproc)" opcache; \
    a2enmod rewrite headers expires; \
    printf '%s\n' \
      '<Directory /var/www/html>' \
      '    Options FollowSymLinks' \
      '    AllowOverride All' \
      '    Require all granted' \
      '</Directory>' \
      > /etc/apache2/conf-available/app-document-root.conf; \
    a2enconf app-document-root

COPY docker/php.ini "$PHP_INI_DIR/conf.d/99-app.ini"
COPY src/ /var/www/html/

EXPOSE 80

CMD ["apache2-foreground"]
