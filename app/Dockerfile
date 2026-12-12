FROM php:8.3-apache

RUN apt-get update && apt-get install -y --no-install-recommends curl && rm -rf /var/lib/apt/lists/*
RUN docker-php-ext-install pdo pdo_mysql

COPY --chown=www-data:www-data . /var/www/html/
RUN chmod -R 777 /var/www/html/uploads

EXPOSE 80
