FROM webdevops/php-apache:8.5 AS php-dev

WORKDIR /app

# 2. Install needed packages
ADD https://github.com/mlocati/docker-php-extension-installer/releases/latest/download/install-php-extensions /usr/local/bin/
RUN chmod +x /usr/local/bin/install-php-extensions && \
    install-php-extensions zip sockets pdo_mysql intl gd && \
    rm -f /usr/local/bin/install-php-extensions

# 5. Install Composer
#COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

