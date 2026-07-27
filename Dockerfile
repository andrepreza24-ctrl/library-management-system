FROM php:8.2-apache

# Instala la extensión pdo_mysql, que es el "traductor" entre PDO y MySQL
RUN docker-php-ext-install pdo pdo_mysql