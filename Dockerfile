FROM public.ecr.aws/docker/library/php:8.3-apache

# Устанавливаем расширение PDO MySQL и включаем поддержку .htaccess.
RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite

# Apache должен отдавать наружу только содержимое public/.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf \
    && sed -ri "s!/var/www/!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html

# Composer используется внутри контейнера — устанавливать его в Windows не нужно.
COPY --from=public.ecr.aws/docker/library/composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json ./
RUN composer install --no-interaction --prefer-dist --no-progress

COPY . .

# Smarty должен иметь право записывать скомпилированные шаблоны и кэш.
RUN mkdir -p storage/cache storage/compile storage/logs \
    && chown -R www-data:www-data storage

EXPOSE 80
