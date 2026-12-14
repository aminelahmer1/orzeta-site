# Image de test pour Render (ou tout hébergeur Docker) : PHP 8.2 + Apache, comme chez OVH.
FROM php:8.2-apache

# Modules Apache utilisés par le .htaccess (adresses propres, en-têtes, cache, compression)
RUN a2enmod rewrite headers expires deflate \
 && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
 && sed -ri 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
 && sed -ri 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf

# Render donne le port dans la variable PORT (10000 par défaut)
ENV PORT=10000

COPY . /var/www/html/

# Dossier de la base des messages (SQLite), modifiable par Apache
RUN mkdir -p /var/www/html/data && chown -R www-data:www-data /var/www/html/data

EXPOSE 10000
