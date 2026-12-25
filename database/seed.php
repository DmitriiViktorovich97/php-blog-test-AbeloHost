<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Database\Connection;

$pdo = Connection::create();
$pdo->beginTransaction();

try {
    $categories = [
        ['name' => 'Технологии',
            'slug' => 'technology',
            'description' => 'Новости, идеи и понятные объяснения мира технологий.'],
        ['name' => 'Образ жизни',
            'slug' => 'lifestyle',
            'description' => 'Практичные советы и идеи для повседневной жизни.'],
        ['name' => 'Путешествия',
            'slug' => 'travel',
            'description' => 'Маршруты, впечатления и полезные рекомендации для поездок.'],
        ['name' => 'Бизнес',
            'slug' => 'business',
            'description' => 'Истории компаний, предпринимательство и рабочие инструменты.'],
    ];

    $categoryIds = [];
    $categoryStatement = $pdo->prepare(
        'INSERT INTO categories (name, slug, description) VALUES (:name, :slug, :description) AS incoming
         ON DUPLICATE KEY UPDATE name = incoming.name, description = incoming.description'
    );

    foreach ($categories as $category) {
        $categoryStatement->execute($category);
        $find = $pdo->prepare('SELECT id FROM categories WHERE slug = :slug');
        $find->execute(['slug' => $category['slug']]);
        $categoryIds[$category['slug']] = (int)$find->fetchColumn();
    }

    $articles = [
        ['title' => 'Как технологии меняют привычные сервисы',
            'slug' => 'technology-in-everyday-services',
            'description' => 'Разбираемся, как цифровые инструменты делают повседневные задачи проще.',
            'image' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1200&q=85',
            'date' => '2026-12-20 10:00:00',
            'views' => 245,
            'categories' => ['technology',
                'business']],
        ['title' => 'Пять полезных цифровых привычек',
            'slug' => 'five-digital-habits',
            'description' => 'Небольшие привычки, которые помогают лучше организовать день.',
            'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=85',
            'date' => '2026-12-18 10:00:00',
            'views' => 182,
            'categories' => ['technology',
                'lifestyle']],
        ['title' => 'Рабочее место без лишнего',
            'slug' => 'minimal-workspace',
            'description' => 'Как организовать удобное пространство для сосредоточенной работы.',
            'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=85',
            'date' => '2026-12-15 10:00:00',
            'views' => 96,
            'categories' => ['lifestyle',
                'business']],
        ['title' => 'Как спланировать короткое путешествие',
            'slug' => 'plan-a-short-trip',
            'description' => 'Планируем поездку на выходные без сложной подготовки.',
            'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=85',
            'date' => '2026-12-12 10:00:00',
            'views' => 310,
            'categories' => ['travel',
                'lifestyle']],
        ['title' => 'Что взять с собой в поездку',
            'slug' => 'packing-for-a-trip',
            'description' => 'Компактный список вещей для комфортной дороги.',
            'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=1200&q=85',
            'date' => '2026-12-10 10:00:00',
            'views' => 154,
            'categories' => ['travel']],
        ['title' => 'Город, который приятно исследовать пешком',
            'slug' => 'walkable-city',
            'description' => 'Почему прогулки помогают увидеть место с неожиданной стороны.',
            'image' => 'https://images.unsplash.com/photo-1519608487953-e999c86e7455?auto=format&fit=crop&w=1200&q=85',
            'date' => '2026-12-08 10:00:00',
            'views' => 87,
            'categories' => ['travel']],
        ['title' => 'С чего начинается небольшой бизнес',
            'slug' => 'starting-small-business',
            'description' => 'Основы проверки идеи и первых шагов предпринимателя.',
            'image' => 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1200&q=85',
            'date' => '2026-12-05 10:00:00',
            'views' => 420,
            'categories' => ['business']],
        ['title' => 'Как выбрать инструменты для команды',
            'slug' => 'tools-for-a-team',
            'description' => 'На что смотреть при выборе сервисов для совместной работы.',
            'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1200&q=85',
            'date' => '2026-12-03 10:00:00',
            'views' => 205,
            'categories' => ['business',
                'technology']],
        ['title' => 'Почему важно описывать процессы',
            'slug' => 'documenting-processes',
            'description' => 'Понятные процессы экономят время и помогают команде расти.',
            'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=85',
            'date' => '2026-11-30 10:00:00',
            'views' => 118,
            'categories' => ['business']],
        ['title' => 'Небольшие перерывы и большая продуктивность',
            'slug' => 'small-breaks-productivity',
            'description' => 'Как отдыхать в течение дня и возвращаться к задачам с ясной головой.',
            'image' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=85',
            'date' => '2026-11-27 10:00:00',
            'views' => 76,
            'categories' => ['lifestyle']],
        ['title' => 'Как читать больше и не перегружаться',
            'slug' => 'read-more-without-overload',
            'description' => 'Простой подход к чтению, который легко встроить в расписание.',
            'image' => 'https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1200&q=85',
            'date' => '2026-11-24 10:00:00',
            'views' => 133,
            'categories' => ['lifestyle',
                'technology']],
        ['title' => 'Планирование бюджета поездки',
            'slug' => 'travel-budget-planning',
            'description' => 'Как заранее оценить основные расходы и оставить место для спонтанности.',
            'image' => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1200&q=85',
            'date' => '2026-11-20 10:00:00',
            'views' => 64,
            'categories' => ['travel',
                'business']],
    ];

    $extraTopics = [
        'technology' => [
            ['Искусственный интеллект в повседневных приложениях',
                'Где интеллектуальные функции уже экономят время и как оценивать их пользу.'],
            ['Облачные сервисы: что хранится в облаке',
                'Разбираемся в облачном хранении, синхронизации и резервных копиях.'],
            ['Как выбрать ноутбук для работы',
                'Практические характеристики, на которые стоит обратить внимание перед покупкой.'],
            ['Пароли и менеджеры паролей',
                'Почему уникальные пароли важны и как удобно управлять ими каждый день.'],
            ['Умный дом без сложной настройки',
                'С чего начать автоматизацию освещения, климата и бытовых сценариев.'],
            ['Что такое открытое программное обеспечение',
                'Чем открытый исходный код полезен пользователям и разработчикам.'],
            ['Видеосвязь: как улучшить качество встреч',
                'Простые настройки звука, света и соединения для комфортного общения.'],
            ['Цифровая гигиена для смартфона',
                'Как навести порядок в приложениях, разрешениях и уведомлениях.'],
            ['Как устроены рекомендации в интернете',
                'Общий принцип рекомендательных систем и влияние настроек пользователя.'],
            ['Резервные копии важных файлов',
                'Понятная стратегия хранения копий документов и фотографий.'],
            ['Небольшой сайт: с чего начать разработку',
                'Как определить структуру, подготовить материалы и выбрать хостинг.'],
            ['Безопасное подключение к публичному Wi-Fi',
                'Что проверить перед подключением к открытой беспроводной сети.'],
        ],
        'lifestyle' => [
            ['Планирование недели без перегруженного расписания',
                'Как выделить главное и оставить в календаре свободное время.'],
            ['Утренний ритуал, который легко поддерживать',
                'Почему короткая последовательность простых действий часто работает лучше сложных планов.'],
            ['Как поддерживать порядок на рабочем столе',
                'Практичные правила для документов, заметок и повседневных мелочей.'],
            ['Домашняя библиотека: как организовать книги',
                'Идеи хранения и каталогизации бумажных и электронных изданий.'],
            ['Осознанные покупки и список перед магазином',
                'Как заранее определить потребности и сократить случайные траты.'],
            ['Прогулки как способ перезагрузиться',
                'Как встроить небольшую прогулку в обычный рабочий день.'],
            ['Как выбрать удобное кресло для дома',
                'На какие параметры посадки и регулировки обратить внимание.'],
            ['Простые блюда для насыщенной недели',
                'Как заранее подготовить базовые продукты и сэкономить время на кухне.'],
            ['Цифровой детокс без радикальных ограничений',
                'Мягкий способ сократить отвлечения и вернуть внимание к важным делам.'],
            ['Как вести личные заметки',
                'Сравниваем простые подходы к записям, спискам и идеям.'],
            ['Сон и вечерний распорядок',
                'Какие бытовые привычки помогают сделать завершение дня спокойнее.'],
            ['Минимализм в повседневных вещах',
                'Как постепенно оставить только то, чем действительно пользуешься.'],
        ],
        'travel' => [
            ['Маршрут на один день в незнакомом городе',
                'Как совместить главные места, прогулки и время на спонтанные открытия.'],
            ['Путешествие на поезде: полезная подготовка',
                'Что проверить перед отправлением и как сделать дорогу комфортнее.'],
            ['Как искать жильё для короткой поездки',
                'Критерии расположения, условий отмены и удобств при выборе размещения.'],
            ['Путешествие налегке: компактный багаж',
                'Как собрать универсальный набор вещей и не брать лишнее.'],
            ['Фотографии в поездке: простые приёмы',
                'Как замечать интересные детали и снимать атмосферу места.'],
            ['Путешествие в межсезонье',
                'Преимущества спокойных дат и особенности подготовки к переменчивой погоде.'],
            ['Как пользоваться городским транспортом туристу',
                'Планирование маршрута, билеты и полезные приложения для передвижения.'],
            ['Природные маршруты для начинающих',
                'Как выбрать прогулку по силам и подготовиться к безопасному выходу.'],
            ['Документы и бронирования в одной папке',
                'Удобный способ хранить подтверждения поездки и важные контакты.'],
            ['Как составить реалистичный бюджет путешествия',
                'Основные категории расходов и небольшой резерв на непредвиденные ситуации.'],
            ['Местная кухня как часть путешествия',
                'Как знакомиться с региональными блюдами и выбирать места для обеда.'],
            ['Что проверить перед возвращением домой',
                'Короткий список дел перед выездом из отеля и дорогой обратно.'],
        ],
        'business' => [
            ['Проверка бизнес-идеи до запуска',
                'Как поговорить с потенциальными клиентами и проверить реальный спрос.'],
            ['Первые метрики небольшого проекта',
                'Какие показатели помогают понять динамику продукта без сложной аналитики.'],
            ['Как подготовить понятное коммерческое предложение',
                'Структура документа, которая помогает быстро объяснить ценность услуги.'],
            ['Планирование задач небольшой команды',
                'Как распределять ответственность и отслеживать договорённости.'],
            ['Клиентский сервис как преимущество бизнеса',
                'Почему скорость ответа и ясные ожидания влияют на доверие клиентов.'],
            ['Как оценить расходы перед запуском',
                'Составляем список обязательных затрат и планируем финансовый резерв.'],
            ['Автоматизация повторяющихся операций',
                'Как находить рутинные процессы и выбирать задачи для автоматизации.'],
            ['Понятная аналитика для владельца проекта',
                'Как собрать основные цифры в одном отчёте и регулярно их проверять.'],
            ['Работа с обратной связью клиентов',
                'Как превращать замечания и вопросы в конкретные улучшения продукта.'],
            ['Контент-план для небольшого бизнеса',
                'Как поддерживать регулярность публикаций и не повторять одни и те же темы.'],
            ['Как подготовиться к переговорам',
                'Цели встречи, вопросы второй стороны и фиксация следующих шагов.'],
            ['Документы и процессы при росте команды',
                'Что стоит описать заранее, чтобы новые сотрудники быстрее включались в работу.'],
        ],
    ];

    $extraImages = [
        'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=85',
        'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1200&q=85',
        'https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1200&q=85',
        'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=85',
        'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1200&q=85',
        'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=85',
    ];

    $extraIndex = 0;
    foreach ($extraTopics as $categorySlug => $topics) {
        foreach ($topics as $topicIndex => [$title, $description]) {
            $slug = $categorySlug . '-guide-' . str_pad((string)($topicIndex + 1), 2, '0', STR_PAD_LEFT);
            $publishedAt = (new DateTimeImmutable('2026-12-19 09:00:00'))
                ->modify('-' . ($topicIndex + 1) . ' days')
                ->modify('-' . (array_search($categorySlug, array_keys($extraTopics), true) * 2) . ' hours');

            $articles[] = [
                'title' => $title,
                'slug' => $slug,
                'description' => $description,
                'image' => $extraImages[$extraIndex % count($extraImages)],
                'date' => $publishedAt->format('Y-m-d H:i:s'),
                'views' => 35 + (($extraIndex * 47) % 850),
                'categories' => [$categorySlug],
            ];
            $extraIndex++;
        }
    }

    $articleStatement = $pdo->prepare(
        'INSERT INTO articles (title, slug, description, content, image, views, status, published_at)
         VALUES (:title, :slug, :description, :content, :image, :views, "published", :published_at) AS incoming
         ON DUPLICATE KEY UPDATE title = incoming.title, description = incoming.description,
         content = incoming.content, image = incoming.image, published_at = incoming.published_at'
    );
    $findArticle = $pdo->prepare('SELECT id FROM articles WHERE slug = :slug');
    $deleteLinks = $pdo->prepare('DELETE FROM article_categories WHERE article_id = :article_id');
    $link = $pdo->prepare('INSERT INTO article_categories (article_id, category_id) VALUES (:article_id, :category_id)');

    foreach ($articles as $article) {
        $articleStatement->execute([
            'title' => $article['title'],
            'slug' => $article['slug'],
            'description' => $article['description'],
            'content' => $article['description'] . "\n\n" . 'В этом материале разберём основные принципы темы, практические шаги и типичные вопросы.' . "\n\n" . 'Начните с небольшой проверки на практике: определите цель, подготовьте инструменты и оцените результат. Такой подход помогает двигаться последовательно и корректировать план.' . "\n\n" . 'Главная идея — выбрать понятный следующий шаг, проверить его в реальных условиях и сохранить то, что действительно работает.',
            'image' => $article['image'],
            'views' => $article['views'],
            'published_at' => $article['date'],
        ]);
        $findArticle->execute(['slug' => $article['slug']]);
        $articleId = (int)$findArticle->fetchColumn();
        $deleteLinks->execute(['article_id' => $articleId]);

        foreach ($article['categories'] as $slug) {
            $link->execute(['article_id' => $articleId,
                'category_id' => $categoryIds[$slug]]);
        }
    }

    $pdo->commit();
    echo 'Сиды успешно добавлены: ' . count($categories) . ' категорий и ' . count($articles) . ' статей.' . PHP_EOL;
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, 'Ошибка сидинга: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
