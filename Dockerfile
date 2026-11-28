FROM php:8.4-cli
RUN docker-php-ext-install mysqli pdo_mysql
WORKDIR /app
COPY . /app
EXPOSE 8080
CMD sh -c 'PORT=${PORT:-8080}; exec php -S 0.0.0.0:${PORT} -t /app'
