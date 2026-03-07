FROM php:8.2-apache

# Enable Apache rewrite module for WordPress
RUN a2enmod rewrite

# Install required PHP extensions
RUN docker-php-ext-install -j$(nproc) \
    mysqli \
    pdo_mysql \
    exif \
    opcache

# Set Apache document root
RUN sed -i 's|/var/www/html|/var/www/html/public_html|g' /etc/apache2/sites-available/000-default.conf

# Copy WordPress files from Emailworkz/public_html to container
COPY Emailworkz/public_html/ /var/www/html/public_html/

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html

# Configure PHP for WordPress
RUN echo "upload_max_filesize = 256M" >> /usr/local/etc/php/conf.d/wordpress.ini && \
    echo "post_max_size = 256M" >> /usr/local/etc/php/conf.d/wordpress.ini && \
    echo "memory_limit = 512M" >> /usr/local/etc/php/conf.d/wordpress.ini && \
    echo "max_execution_time = 300" >> /usr/local/etc/php/conf.d/wordpress.ini && \
    echo "default_socket_timeout = 60" >> /usr/local/etc/php/conf.d/wordpress.ini

EXPOSE 80

CMD ["apache2-foreground"]
