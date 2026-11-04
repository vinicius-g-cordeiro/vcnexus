FROM php:8.5-fpm-alpine AS base

RUN apk add --no-cache \
    postgresql-dev \
    libzip-dev \
    libpng-dev \
    libwebp \
    libxpm \
    libavif \
    libjpeg-turbo-dev \
    freetype-dev \
    icu-dev \
    oniguruma-dev \
    libxml2-dev \
    mysql-client \
    linux-headers \
    imagemagick \
    imagemagick-dev \
    $PHPIZE_DEPS

RUN pecl install imagick \
    && docker-php-ext-enable imagick

FROM base AS builder

ADD --chmod=0755 \
    https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions \
    /usr/local/bin/

RUN install-php-extensions \
    pdo_pgsql pgsql zip gd intl mbstring opcache exif pcntl bcmath soap

# RUN pecl install xdebug-3.4.0 && \
#     docker-php-ext-enable xdebug;

RUN curl -sS https://getcomposer.org/installer | php -- \
    --install-dir=/usr/local/bin \
    --filename=composer

RUN php -m | grep -E 'gd|zip|xdebug|pdo_pgsql|opcache|redis'

FROM base AS runtime

RUN pecl install redis \
    && docker-php-ext-enable redis;

COPY --from=builder /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=builder /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/
COPY --from=builder /usr/local/bin/composer /usr/local/bin/composer

RUN addgroup -g 1000 www && \
    adduser -D -u 1000 -G www www

RUN mkdir -p /var/www/storage /var/www/bootstrap/cache && \
    chown -R www:www /var/www

RUN mkdir -p /run/secrets && \
    chown -R www:www /run/secrets

# ## make executable the backend/bin/nexus.php file with chown and chmod
# RUN mkdir -p /var/www/bin && \
#     chown -R www:www /var/www/bin \
#     && chmod +x /var/www/bin/nexus.php

USER www

EXPOSE 9000

CMD ["php-fpm"]
