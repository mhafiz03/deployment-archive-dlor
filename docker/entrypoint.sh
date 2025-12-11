#!/bin/sh
set -e

# Set permissions for Laravel directories
# chown -R www-data:www-data /var/www/*/storage /var/www/*/bootstrap/cache
# chmod -R 775 /var/www/*/storage /var/www/*/bootstrap/cache

# Check and install Composer dependencies if vendor directory is missing
if [ ! -d "vendor" ] && [ -f "composer.json" ]; then
    echo "Vendor directory not found, running composer install..."
    composer install --optimize-autoloader --no-dev --ignore-platform-req=ext-gd --ignore-platform-req=ext-zip || composer update --optimize-autoloader --no-dev --ignore-platform-req=ext-gd --ignore-platform-req=ext-zip
fi

# Check and install NPM dependencies if node_modules is missing
if [ "$SKIP_NPM_BUILD" != "true" ] && [ ! -d "node_modules" ] && [ -f "package.json" ]; then
    echo "Node modules not found, running npm install..."
    npm install
fi

# Run build if artifacts are missing
if [ "$SKIP_NPM_BUILD" != "true" ]; then
    if [ -f "vite.config.js" ] && [ ! -d "public/build" ]; then
        echo "Vite build not found, running npm run build..."
        npm run build
    elif [ -f "webpack.mix.js" ] && [ ! -f "public/mix-manifest.json" ]; then
        echo "Mix manifest not found, running npm run prod..."
        npm run prod
    fi
fi

exec "$@"