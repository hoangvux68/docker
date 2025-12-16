# acen-center/Dockerfile
FROM php:8.2-fpm

# Cài đặt các thư viện hệ thống cần thiết và extension PHP
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# Cài đặt PHP extensions (pdo_mysql là quan trọng nhất để kết nối DB)
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Thiết lập thư mục làm việc
WORKDIR /var/www/html

# Copy toàn bộ source code vào container
COPY . /var/www/html

# Phân quyền cho user www-data (quan trọng để upload ảnh hoạt động)
RUN chown -R www-data:www-data /var/www/html