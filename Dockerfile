FROM php:8.2-apache

WORKDIR /var/www/html

COPY *.php /var/www/html/
COPY src/ /var/www/html/src/
COPY data/ /var/www/html/data/
COPY public/assets/ /var/www/html/public/assets/

RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && chmod -R 775 /var/www/html/data

EXPOSE 80