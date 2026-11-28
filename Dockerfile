FROM php:8.4-apache
RUN docker-php-ext-install pdo_mysql mysqli
COPY . /var/www/html/
WORKDIR /var/www/html
RUN sed -i 's/80/${PORT:-8080}/g' /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf || true
CMD sh -c "sed -i \"s/80/\${PORT:-8080}/g\" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf && apache2-foreground"
