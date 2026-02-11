FROM richarvey/nginx-php-fpm:latest

# Install Node.js for npm build (PostgreSQL extension may be pre-installed)
USER root
RUN apk add --no-cache nodejs npm

COPY . .

# Install Composer dependencies first
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Remove existing broken symlink and create correct one
RUN rm -f public/storage && php artisan storage:link

# Set proper permissions for storage
RUN chown -R www-data:www-data /var/www/html/storage && \
    chmod -R 775 /var/www/html/storage

# Run database migrations and seeders (only if database is available)
# Note: This will run during Docker build, so make sure your DB is configured
# or run these manually via deployment hooks instead
RUN php artisan migrate --force || true
RUN php artisan db:seed --force || true

# AGGRESSIVE: Force update vehicle assignments during build
RUN php artisan vehicles:fix-assignments || echo "Vehicle fix failed during build"

ENV SKIP_COMPOSER=1
ENV WEBROOT=/var/www/html/public
ENV PHP_ERRORS_STDERR=1
ENV RUN_SCRIPTS=1
ENV REAL_IP_HEADER=1
ENV APP_ENV=production
ENV APP_DEBUG=false
ENV LOG_CHANNEL=stderr
ENV COMPOSER_ALLOW_SUPERUSER=1

CMD ["/start.sh"]
