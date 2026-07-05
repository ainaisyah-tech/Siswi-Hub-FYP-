# Multi-stage containerization build for production deployment
FROM php:8.2-fpm-alpine

# Install system dependencies and MySQL PDO extensions
RUN apk add --no-cache nginx libpng-dev libjpeg-turbo-dev freetype-dev zip libzip-dev git \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql gd zip bcmath

# Copy composer package installer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --optimize-autoloader

# Integrate customized Nginx server routing configs
COPY ./docker/nginx.conf /etc/nginx/nginx.conf
EXPOSE 80

CMD ["sh", "-c", "nginx && php-fpm"]
