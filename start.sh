#!/bin/bash

# Clear all caches first, then re-cache for production
cd /var/www/html && php artisan config:clear
cd /var/www/html && php artisan route:clear
cd /var/www/html && php artisan view:clear
# Then cache for better performance
cd /var/www/html && php artisan config:cache
cd /var/www/html && php artisan route:cache
cd /var/www/html && php artisan view:cache

# Copy custom nginx configuration
if [ -f /var/www/html/conf/nginx/nginx-site.conf ]; then
    cp /var/www/html/conf/nginx/nginx-site.conf /etc/nginx/sites-available/default
fi

# Run migrations first
cd /var/www/html && php artisan migrate --force

# Run Laravel deployment script
if [ -f /var/www/html/scripts/00-laravel-deploy.sh ]; then
    /var/www/html/scripts/00-laravel-deploy.sh
fi

# Start PHP-FPM
exec php-fpm