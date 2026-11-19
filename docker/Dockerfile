FROM php:8.5-apache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && rm -rf /var/lib/apt/lists/* \
    && install-php-extensions pdo_mysql zip \
    && a2enmod rewrite

# Step debugging is opt-in: docker compose build --build-arg INSTALL_XDEBUG=true
ARG INSTALL_XDEBUG=false
RUN if [ "$INSTALL_XDEBUG" = "true" ]; then install-php-extensions xdebug; fi

COPY 000-default.conf /etc/apache2/sites-available/000-default.conf
COPY php.ini /usr/local/etc/php/conf.d/zz-app.ini

# Composer runs as the host user (see Makefile), so it needs a writable home.
ENV COMPOSER_HOME=/tmp/composer

WORKDIR /var/www
