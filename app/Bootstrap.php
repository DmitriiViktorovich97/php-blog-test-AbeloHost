<?php

declare(strict_types=1);

namespace App;

use Smarty\Smarty;

final class Bootstrap
{
    public function run(): void
    {
        $smarty = new Smarty();

        // Все пути задаём относительно корня проекта.
        $root = dirname(__DIR__);

        $smarty->setTemplateDir($root . '/resources/templates');
        $smarty->setCompileDir($root . '/storage/compile');
        $smarty->setCacheDir($root . '/storage/cache');
        $smarty->setConfigDir($root . '/config');

        // Демонстрационные материалы для главной страницы блога.
        // Позже эти данные будут поступать из базы данных.
        $posts = [
            [
                'slug' => 'everyday-carry',
                'title' => 'Вещи, которые делают повседневную жизнь проще',
                'date' => '25 декабря 2026',
                'excerpt' => 'Небольшие полезные находки, продуманные детали и практичные решения, которые помогают каждый день.',
                'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=85',
                'imageAlt' => 'Городской рюкзак для повседневных вещей',
            ],
            [
                'slug' => 'people-and-technology',
                'title' => 'Человек и технологии: что меняется вокруг нас',
                'date' => '22 декабря 2026',
                'excerpt' => 'Разбираемся в новых привычках, интересных разработках и технологиях, которые постепенно входят в нашу жизнь.',
                'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=900&q=85',
                'imageAlt' => 'Портрет человека',
            ],
            [
                'slug' => 'coffee-break',
                'title' => 'Искусство небольших перерывов',
                'date' => '18 декабря 2026',
                'excerpt' => 'Почему иногда полезно остановиться, переключиться и посмотреть на привычные задачи немного иначе.',
                'image' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=900&q=85',
                'imageAlt' => 'Кофе и кофейные зёрна',
            ],
        ];

        $categories = [
            ['id' => 1, 'name' => 'Категория 1', 'slug' => 'category-1', 'posts' => $posts],
            ['id' => 2, 'name' => 'Категория 2', 'slug' => 'category-2', 'posts' => $posts],
            ['id' => 3, 'name' => 'Категория 3', 'slug' => 'category-3', 'posts' => $posts],
            ['id' => 4, 'name' => 'Категория 4', 'slug' => 'category-4', 'posts' => $posts],
        ];

        $smarty->assign('pageTitle', 'Блог AbeloHost');
        $smarty->assign('categories', $categories);
        $smarty->assign('currentYear', date('Y'));

        $smarty->display('home.tpl');
    }
}
