FROM php:8.4-apache
RUN docker-php-ext-install pdo_mysql mysqli
COPY . /var/www/html/
WORKDIR /var/www/html
RUN chmod +x /var/www/html/start.sh
CMD ["/var/www/html/start.sh"]
