FROM php:8.2-apache

RUN apt-get update && apt-get install -y default-mysql-client git zip

RUN docker-php-ext-install pdo pdo_mysql
RUN a2enmod rewrite

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ENV APACHE_DOCUMENT_ROOT /app/web

RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && echo '<Directory /app/web/>\n    Require all granted\n</Directory>' >> /etc/apache2/apache2.conf

WORKDIR /app
COPY . /app

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["docker-entrypoint.sh"]
