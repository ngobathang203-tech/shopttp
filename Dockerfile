FROM php:8.1-apache
# Cài đặt extension mysqli cho PHP
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli