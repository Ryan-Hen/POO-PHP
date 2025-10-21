FROM php:8.2-apache

# Instala extensões do PHP necessárias
RUN docker-php-ext-install pdo pdo_mysql

# Habilita mod_rewrite do Apache (útil futuramente)
RUN a2enmod rewrite

# Define pasta padrão
WORKDIR /var/www/html
