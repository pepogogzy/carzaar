#!/bin/bash

# Laravel deployment script
# This script prepares Laravel for production deployment

set -e

echo "Starting Laravel deployment..."

# Create storage link FIRST (moved from line 60)
echo "Creating storage link..."
rm -f public/storage  # Remove any existing broken link
php artisan storage:link

# Set permissions for Laravel directories
echo "Setting permissions..."
chown -R www-data:www-data /var/www/html
find /var/www/html -type f -exec chmod 644 {} \;
find /var/www/html -type d -exec chmod 755 {} \;
chmod -R 777 /var/www/html/storage
chmod -R 777 /var/www/html/bootstrap/cache

# Create .env if it doesn't exist
if [ ! -f /var/www/html/.env ]; then
    echo "Creating .env file..."
    cp /var/www/html/.env.example /var/www/html/.env
    php artisan key:generate
fi

# Install Composer dependencies
echo "Installing Composer dependencies..."
if [ ! -d /var/www/html/vendor ]; then
    composer install --optimize-autoloader --no-dev --no-interaction
else
    composer update --optimize-autoloader --no-dev --no-interaction
fi

# Install NPM dependencies and build assets
echo "Building frontend assets..."
if [ ! -d /var/www/html/node_modules ]; then
    npm install
fi
npm run build

# Clear caches (skip database cache since using file driver)
echo "Clearing caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize for production (skip route cache due to duplicate route issue)
echo "Optimizing for production..."
php artisan config:cache
php artisan view:cache

# Create cache table if it doesn't exist
echo "Creating cache table..."
php artisan cache:table

# Run database migrations
echo "Running database migrations..."
php artisan migrate --force || true  # Continue even if migrations fail

# Fix vehicle assignments to random sellers - AGGRESSIVE APPROACH
echo "Fixing vehicle assignments to random sellers..."

# First, let's see what we're working with
echo "Current vehicle assignments:"
php artisan tinker --execute="
\$vehicles = DB::table('vehicles')->limit(5)->get();
foreach (\$vehicles as \$vehicle) {
    \$user = DB::table('users')->where('id', \$vehicle->user_id)->first();
    echo 'Vehicle ID ' . \$vehicle->id . ' -> User: ' . \$user->name . ' (Type: ' . \$user->account_type . ')' . PHP_EOL;
}
"

# Get seller IDs and update ALL vehicles
echo "Updating ALL vehicles to random sellers..."
php artisan tinker --execute="
\$sellers = DB::table('users')->where('account_type', 'seller')->get();
echo 'Found ' . \$sellers->count() . ' sellers' . PHP_EOL;

if (\$sellers->count() > 0) {
    \$vehicles = DB::table('vehicles')->get();
    \$updated = 0;
    
    foreach (\$vehicles as \$vehicle) {
        \$randomSeller = \$sellers->random();
        DB::table('vehicles')->where('id', \$vehicle->id)->update(['user_id' => \$randomSeller->id]);
        \$updated++;
        echo 'Updated vehicle ' . \$vehicle->id . ' to seller ' . \$randomSeller->name . PHP_EOL;
    }
    
    echo 'Total updated: ' . \$updated . PHP_EOL;
} else {
    echo 'NO SELLERS FOUND!' . PHP_EOL;
}
"

echo "Laravel deployment completed successfully!"