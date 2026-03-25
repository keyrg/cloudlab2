# vamos a usar una imagen base de php
FROM php:8.1-apache

#instalar las dependencias necesarias para conectar con postgres
RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql

#ahora copiamos el contenido de mi app al container
COPY . /var/www/html/

#exponiendo el puerto 80 
EXPOSE 80