#!/bin/sh
set -eu

# Bind mount перекрывает права, заданные при сборке образа,
# поэтому подготавливаем каталоги Smarty при каждом запуске контейнера.
mkdir -p /var/www/html/storage/cache /var/www/html/storage/compile /var/www/html/storage/logs
chown -R www-data:www-data /var/www/html/storage
chmod -R u+rwX,g+rwX /var/www/html/storage

exec apache2-foreground
