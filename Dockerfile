# Pake image PHP 8.2 dengan Apache
FROM php:8.2-apache

# Install ekstensi yang dibutuhin CodeIgniter 4
RUN apt-get update && apt-get install -y \
    libicu-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install intl mysqli pdo pdo_mysql zip

# Aktifin mod_rewrite Apache (biar routing URL CI4 lo gak error/Not Found)
RUN a2enmod rewrite

# Ganti DocumentRoot Apache ke folder /public (standar keamanan CI4)
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Copy semua file kodingan lo ke dalem container
COPY . /var/www/html/

# Kasih akses nulis ke folder writable dan uploads (biar file PDF bisa di-save)
RUN mkdir -p /var/www/html/public/uploads
RUN chown -R www-data:www-data /var/www/html/writable /var/www/html/public/uploads