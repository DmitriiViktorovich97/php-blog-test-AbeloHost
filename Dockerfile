FROM mirror.gcr.io/library/php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev libzip5 unzip \
    && apt-mark manual libzip5 \
    && docker-php-ext-install pdo_mysql zip \
    && apt-get purge -y libzip-dev \
    && apt-get autoremove -y \
    && rm -rf /var/lib/apt/lists/* \
    && a2enmod rewrite

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf \
    && sed -ri "s!/var/www/!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

COPY --from=mirror.gcr.io/library/composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json ./
RUN composer config -g repos.packagist composer https://mirrors.aliyun.com/composer/ \
    && composer install --no-interaction --prefer-dist --no-progress --optimize-autoloader

COPY . .

RUN mkdir -p storage/cache storage/compile storage/logs \
    && chown -R www-data:www-data storage

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]

EXPOSE 80
