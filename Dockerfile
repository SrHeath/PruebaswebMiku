FROM php:8.2-apache

# Configurar Apache para usar la variable de entorno PORT que inyecta Cloud Run
ENV PORT=8080
RUN sed -i 's/Listen 80/Listen ${PORT}/g' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g' /etc/apache2/sites-available/000-default.conf \
    && echo "ServerName localhost" >> /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . /var/www/html/

# Dar permisos al usuario de Apache para que recibir.php pueda escribir datos_guardados.json
RUN chown -R www-data:www-data /var/www/html

EXPOSE 8080
