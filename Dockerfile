FROM php:8.3-apache

# Устанавливаем расширения PHP для работы с MySQL и включаем маршрутизацию Apache.
RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite

# Настраиваем Apache так, чтобы публичной директорией проекта была public/.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!$APACHE_DOCUMENT_ROOT!g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's!/var/www/!$APACHE_DOCUMENT_ROOT!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html

# Composer нужен только для установки PHP-зависимостей.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json ./
RUN composer install --no-interaction --prefer-dist --no-progress

COPY . .

# Каталоги Smarty должны быть доступны пользователю Apache.
RUN mkdir -p storage/cache storage/compile storage/logs \
    && chown -R www-data:www-data storage

EXPOSE 80
