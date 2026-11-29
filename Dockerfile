FROM php:8.2-fpm

# Instal Nginx dan library sistem untuk PostgreSQL & pemrosesan gambar
RUN apt-get update && apt-get install -y \
    nginx \
    libpq-dev \
    libpng-dev \
    libjpeg-dev \
    libwebp-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install pdo pdo_pgsql gd \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

# Salin seluruh kode project ke dalam container
COPY . /var/www/html

# Salin konfigurasi Nginx
RUN rm -f /etc/nginx/sites-enabled/default
COPY docker/nginx.conf /etc/nginx/conf.d/default.conf

# Pastikan folder uploads tersedia dan dapat ditulis oleh PHP
RUN mkdir -p /var/www/html/backend/public/uploads \
    && chown -R www-data:www-data /var/www/html/backend/public/uploads \
    && chmod -R 775 /var/www/html/backend/public/uploads

EXPOSE 80

# Jalankan PHP-FPM di background dan Nginx di foreground
CMD ["sh", "-c", "php-fpm -D && nginx -g 'daemon off;'"]