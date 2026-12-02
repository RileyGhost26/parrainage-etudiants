FROM php:8.2-apache
WORKDIR /var/www/html
COPY public/ /var/www/html/
COPY src/ /var/www/html/src/
COPY data/ /var/www/html/data/
RUN chown -R www-data:www-data /var/www/html/data && chmod -R 775 /var/www/html/data
EXPOSE 80
