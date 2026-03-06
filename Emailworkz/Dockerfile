FROM php:8.2-apache

# Enable Apache rewrite module for WordPress
RUN a2enmod rewrite

# Install required PHP extensions
RUN apt-get update && apt-get install -y \
    libmysqlclient21 \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install -j$(nproc) \
    mysqli \
    pdo_mysql \
    exif \
    opcache

# Set Apache document root
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public_html
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf

# Copy application files
COPY public_html/ /var/www/html/public_html/

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html/public_html

# Configure PHP settings
RUN echo "upload_max_filesize = 64M" >> /usr/local/etc/php/conf.d/wordpress.ini \
    && echo "post_max_size = 64M" >> /usr/local/etc/php/conf.d/wordpress.ini \
    && echo "memory_limit = 256M" >> /usr/local/etc/php/conf.d/wordpress.ini

EXPOSE 80

CMD ["apache2-foreground"]
