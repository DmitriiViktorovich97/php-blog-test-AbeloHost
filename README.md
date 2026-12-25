# Тестовый блог AbeloHost

Небольшой блог на чистом PHP 8.3, MySQL 8 и Smarty 5. Проект не использует Laravel, Symfony и ORM.

## Требования

- Docker Desktop с поддержкой Docker Compose.
- Git — для получения исходного кода.

PHP, Composer, MySQL, Node.js и Sass отдельно устанавливать не нужно: они запускаются в контейнерах.

## Быстрый запуск

1. Скопируйте пример настроек:

   **PowerShell:** copy .env.example .env

   **Linux/macOS:** cp .env.example .env

2. Соберите образы и запустите контейнеры:

   docker compose up --build -d

3. Откройте приложение: http://localhost:8080

При первом запуске Docker скачает образы, установит PHP-зависимости через Composer и запустит компиляцию SCSS. Это может занять несколько минут.

## Контейнеры

| Сервис | Назначение | Адрес / порт |
| --- | --- | --- |
| app | PHP 8.3 + Apache + Composer + Smarty | http://localhost:8080 |
| db | MySQL 8 | localhost:3307 |
| assets | Node.js + Sass | компиляция SCSS в фоне |

Внутри Docker-сети PHP подключается к MySQL по адресу db:3306. Для подключения с компьютера используется порт 3307.

## Полезные команды

Посмотреть состояние контейнеров:

    docker compose ps

Посмотреть логи:

    docker compose logs -f

Остановить проект:

    docker compose down

Остановить проект и удалить данные MySQL:

    docker compose down -v

**Внимание:** команда с флагом -v удаляет том с базой данных.

Открыть консоль PHP:

    docker compose exec app bash

Проверить версию PHP:

    docker compose exec app php -v

Проверить установленные PHP-пакеты:

    docker compose exec app composer show

## Структура проекта

    app/
      Database/       Подключение к базе данных
      Bootstrap.php   Инициализация приложения
    config/           Конфигурация
    database/
      migrations/     SQL-миграции
    public/           Публичная директория Apache
      assets/         Скомпилированные ресурсы
    resources/
      scss/           Исходники SCSS
      templates/      Шаблоны Smarty
    routes/           Маршруты приложения
    storage/
      cache/          Кэш Smarty
      compile/        Скомпилированные шаблоны Smarty
      logs/           Журналы приложения

## Принципы разработки

- PHP-код соответствует PSR-12 и использует строгую типизацию.
- Для MySQL используется PDO и подготовленные запросы.
- Smarty отвечает за отображение данных, бизнес-логика остаётся в PHP.
- Публичной директорией является только public/.
- Секреты и локальные настройки хранятся в .env, этот файл не добавляется в Git.
- Комментарии в исходном коде пишутся на русском языке.

## Текущий статус

Настроено базовое окружение Docker, автозагрузка Composer, Smarty, PDO MySQL и компиляция SCSS. Реализация страниц блога, маршрутизации, схемы БД и тестовых данных выполняется следующими этапами.
