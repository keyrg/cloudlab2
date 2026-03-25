# vamos a usar una imagen base de php
FROM php:8.1-apache

# instalar dependencias necesarias para postgres
RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pgsql pdo pdo_pgsql

# copiar app
COPY . /var/www/html/

# exponer puerto
EXPOSE 80