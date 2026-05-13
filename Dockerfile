# Dockerfile - Lotería v1.1
# Desarrollo de Software II - 750009C
# Despliega el juego en un servidor Apache con PHP

FROM php:8.0-apache

# Instalar extensión mysqli
RUN docker-php-ext-install mysqli

# Copiar archivos del proyecto al directorio de Apache
COPY . /var/www/html/

# Asignar permisos correctos
RUN chown -R www-data:www-data /var/www/html/

# Exponer puerto 80
EXPOSE 80

# Apache se inicia automáticamente
CMD ["apache2-foreground"]
