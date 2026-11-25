FROM php:8.2-apache

RUN docker-php-ext-install mysqli mbstring && docker-php-ext-enable mysqli mbstring
RUN a2enmod rewrite

COPY . /var/www/html/

EXPOSE 80
