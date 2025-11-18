FROM php:8.2-apache

RUN docker-php-ext-install mysqli pdo pdo_mysql

COPY Bart-Tech-site-futebol-main/ /var/www/html/

WORKDIR /var/www/html

RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

EXPOSE 80
