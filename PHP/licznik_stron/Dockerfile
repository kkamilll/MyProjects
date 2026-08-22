FROM php:8.2-apache

# Instalacja rozszerzenia mysqli wymaganego do komunikacji z bazą danych
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Kopiowanie plików aplikacji do głównego katalogu serwera Apache
COPY . /var/www/html/

# Eksponowanie portu 80
EXPOSE 80
