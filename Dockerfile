FROM php:8.2-apache

# Install PHP extensions
RUN docker-php-ext-install pdo pdo_mysql

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy application files
COPY . /var/www/html/

# Set permissions
RUN chown -R www-data:www-data /var/www/html/
RUN chmod -R 755 /var/www/html/

# Create upload directories
RUN mkdir -p /var/www/html/uploads /var/www/html/backups
RUN chown -R www-data:www-data /var/www/html/uploads /var/www/html/backups

EXPOSE 80