FROM mirror.gcr.io/library/php:8.3-apache

# Устанавливаем системные зависимости и расширения PHP для работы с MySQL и ZIP-пакетами Composer.
RUN apt-get update \
    && apt-get install -y --no-install-recommends libzip-dev unzip \
    && docker-php-ext-install pdo_mysql zip \
    && apt-get purge -y --auto-remove libzip-dev \
    && rm -rf /var/lib/apt/lists/* \
    && a2enmod rewrite

# Apache должен отдавать наружу только содержимое public/.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf \
    && sed -ri "s!/var/www/!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html

# При запуске подготавливаем права на storage после подключения bind mount.
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Composer используется внутри контейнера — устанавливать его в Windows не нужно.
COPY --from=mirror.gcr.io/library/composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json ./
RUN composer install --no-interaction --prefer-dist --no-progress

COPY . .

# Smarty должен иметь право записывать скомпилированные шаблоны и кэш.
RUN mkdir -p storage/cache storage/compile storage/logs \
    && chown -R www-data:www-data storage

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]

EXPOSE 80
