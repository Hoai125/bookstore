# PHP 5.6 (FPM) + extension pdo_mysql cho project bookstore
FROM php:5.6-fpm

RUN docker-php-ext-install pdo_mysql mysqli

# Cho phep PHP-FPM doc bien moi truong DB_* cua container
RUN printf "[www]\nclear_env = no\n" > /usr/local/etc/php-fpm.d/zz-env.conf

WORKDIR /var/www/html
COPY . /var/www/html
