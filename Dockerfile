FROM php:8.2-fpm-alpine

# Install system dependencies and PHP extensions required by Laravel
RUN set -eux; \
    apk add --no-cache \
      bash \
      git \
      curl \
      icu-dev \
      oniguruma-dev \
      libzip-dev \
      zlib-dev \
      unzip; \
    docker-php-ext-configure intl; \
    docker-php-ext-install -j"$(nproc)" \
      pdo_mysql \
      bcmath \
      intl \
      exif \
      pcntl \
      zip \
      opcache; \
    { \
      echo "opcache.enable=1"; \
      echo "opcache.enable_cli=1"; \
      echo "opcache.jit=1255"; \
      echo "opcache.jit_buffer_size=128M"; \
      echo "opcache.memory_consumption=256"; \
      echo "opcache.max_accelerated_files=20000"; \
    } > /usr/local/etc/php/conf.d/opcache.ini

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /var/www/html

EXPOSE 9000
CMD ["php-fpm", "-F"]
