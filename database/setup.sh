#!/usr/bin/env bash
set -Eeuo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

if ! docker compose ps --status running --services | grep -qx 'db'; then
    echo "Ошибка: контейнер db не запущен. Сначала выполните: docker compose up -d"
    exit 1
fi

if ! docker compose ps --status running --services | grep -qx 'app'; then
    echo "Ошибка: контейнер app не запущен. Сначала выполните: docker compose up -d"
    exit 1
fi

echo "[1/2] Применяем миграцию..."
docker compose exec -T db sh -lc 'MYSQL_PWD="$MYSQL_PASSWORD" mysql --protocol=TCP -h 127.0.0.1 -u"$MYSQL_USER" "$MYSQL_DATABASE"' < database/migrations/001_create_blog_tables.sql

echo "[2/2] Заполняем базу тестовыми данными..."
docker compose exec -T app php database/seed.php

echo "Готово: миграция применена, сиды выполнены."
