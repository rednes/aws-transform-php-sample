FROM php:8.5-fpm

# Set working directory
WORKDIR /var/www/html

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    netcat-openbsd

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy application files
COPY . /var/www/html

# Set permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage \
    && chmod -R 755 /var/www/html/bootstrap/cache

# Install dependencies (will be done with mounted volume)
# RUN composer install --no-interaction --no-dev --optimize-autoloader

# Run migrations on startup
CMD bash -c "composer install --no-interaction --optimize-autoloader && \
    until nc -z db 3306; do echo 'Waiting for MySQL...'; sleep 2; done && \
    php artisan migrate --force && \
    php-fpm"

# Expose port 9000
EXPOSE 9000
