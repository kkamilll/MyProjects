FROM php:8.2-apache

# Instalacja rozszerzenia mysqli wymaganego do łączenia z MySQL
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Włączenie mod_rewrite (często przydatne w aplikacjach PHP)
RUN a2enmod rewrite
