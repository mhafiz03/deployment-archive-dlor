# Build Stage
FROM php:8.3.16-fpm-alpine AS build

# Install dependencies needed for compilation
RUN apk add --no-cache \
    freetype-dev \
    libjpeg-turbo-dev \
    libwebp-dev \
    libpng-dev \
    libzip-dev \
    libxml2-dev \
    icu-dev \
    oniguruma-dev \
    libpq-dev \
    unzip \
    curl

RUN curl -sS https://getcomposer.org/installer | php && \
    mv composer.phar /usr/local/bin/composer

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql mbstring zip exif pcntl bcmath intl gd xml fileinfo


# Production Image
FROM php:8.3.16-fpm-alpine AS runtime

# Install only runtime dependencies
RUN apk add --no-cache \
    mysql-client \
    postgresql-client \
    libpng \
    freetype \
    libzip \
    libwebp \
    libjpeg-turbo \
    icu \
    sqlite-libs \
    nodejs \
    npm

# Copy necessary files from build stage
COPY --from=build /usr/local/etc/php/conf.d /usr/local/etc/php/conf.d
COPY --from=build /usr/local/lib/php/extensions /usr/local/lib/php/extensions
COPY --from=build /usr/local/bin/composer /usr/local/bin/composer

COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh
ENTRYPOINT ["/entrypoint.sh"]