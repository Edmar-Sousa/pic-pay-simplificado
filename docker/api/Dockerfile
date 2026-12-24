FROM php:8.5-fpm

ENV timezone="America/Fortaleza"
WORKDIR /var/www/html


RUN apt-get update && apt-get install -y --no-install-recommends \
    curl \
    unzip \
    libtool \
    tzdata \
    libpq-dev \
    && docker-php-ext-install pdo_pgsql bcmath sockets \
    && rm -rf /var/lib/apt/lists/*


RUN set -ex \
    && ln -sf /usr/share/zoneinfo/${timezone} /etc/localtime \
    && echo "${timezone}" > /etc/timezone

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY . .

RUN composer install --prefer-dist --no-dev --optimize-autoloader

EXPOSE 9000

CMD ["php-fpm"]