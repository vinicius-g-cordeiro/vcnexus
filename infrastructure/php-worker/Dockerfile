FROM php:8.5-cli-alpine AS base

RUN apk add --no-cache \
    postgresql-dev \
    libzip-dev \
    libwebp \
    libxpm \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libavif \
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

ARG INSTALL_XDEBUG=false

ADD --chmod=0755 \
    https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions \
    /usr/local/bin/

RUN install-php-extensions \
    pdo_pgsql pgsql zip gd intl mbstring opcache exif pcntl bcmath soap

RUN curl -sS https://getcomposer.org/installer | php -- \
    --install-dir=/usr/local/bin \
    --filename=composer

RUN php -m | grep -E 'gd|zip|xdebug|pdo_pgsql|opcache|redis'

FROM base AS runtime

RUN pecl install redis \
    && docker-php-ext-enable redis;

WORKDIR /var/www

COPY --from=builder /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=builder /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/
COPY --from=builder /usr/local/bin/composer /usr/local/bin/composer


COPY ./backend/composer.json ./backend/composer.lock ./

RUN composer install --no-dev --no-interaction --optimize-autoloader --no-scripts

COPY ./backend .

CMD ["php", "bin/queue-worker.php"]
