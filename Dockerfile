FROM php:8.2-apache

# Install system dependencies and PHP PDO extensions for MySQL & PostgreSQL
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Use production-safe PHP defaults
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

WORKDIR /var/www/html

# Copy application source
COPY . /var/www/html/

# Copy entrypoint script and normalize line endings for Linux
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh \
    && chmod +x /usr/local/bin/docker-entrypoint.sh \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R a+rwX /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf /var/run/apache2 /var/lock/apache2 /var/log/apache2

EXPOSE 7860

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["apache2-foreground"]
