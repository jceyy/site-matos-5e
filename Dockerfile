FROM php:8.2-apache

# Install PDO MySQL extension and enable mod_rewrite
RUN docker-php-ext-install pdo pdo_mysql
RUN a2enmod rewrite

# Copy source (if building image); docker-compose mounts src/ at runtime
COPY src/ /var/www/html/

# Ensure permissions (optional)
RUN chown -R www-data:www-data /var/www/html
