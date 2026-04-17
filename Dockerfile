# Usamos una imagen oficial de PHP con Apache
FROM php:8.2-apache

# Habilitamos el módulo de reescritura de Apache (útil para los Path Params)
RUN a2enmod rewrite

# Copiamos todos tus archivos a la carpeta del servidor
COPY . /var/www/html/

# Exponemos el puerto 80
EXPOSE 80