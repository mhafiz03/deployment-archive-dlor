# Need Node JS 14 which is available in Alpine Linux 3.13
FROM php:7.4-fpm-alpine3.13 AS build

RUN apk add --no-cache \
    libpng-dev \
    libzip-dev \
    oniguruma-dev \
    curl

RUN curl -sS https://getcomposer.org/installer | php && \
    mv composer.phar /usr/local/bin/composer

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Production Image
FROM php:7.4-fpm-alpine3.13 AS runtime

# Install only runtime dependencies
RUN apk add --no-cache \
    libpng \
    freetype \
    libzip \
    oniguruma \
    nodejs \
    npm

# Copy necessary files from build stage
COPY --from=build /usr/local/etc/php/conf.d /usr/local/etc/php/conf.d
COPY --from=build /usr/local/lib/php/extensions /usr/local/lib/php/extensions
COPY --from=build /usr/local/bin/composer /usr/local/bin/composer

COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh
ENTRYPOINT ["/entrypoint.sh"]