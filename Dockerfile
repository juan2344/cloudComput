FROM php:8.0-apache

# extensiones para MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# copiar el código del host al contenedor
COPY ./www /var/www/html/

EXPOSE 80
