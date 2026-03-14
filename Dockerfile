FROM php:8.1-apache
# Cài đặt extension mysqli cho PHP
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli
# CHÍNH LÀ DÒNG NÀY: Copy toàn bộ code từ máy bạn vào thư mục web của server
COPY . /var/www/html/