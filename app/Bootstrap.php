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

        // На старте показываем простую страницу проверки окружения.
        $smarty->assign('pageTitle', 'AbeloHost — тестовый блог');
        $smarty->assign('phpVersion', PHP_VERSION);
        $smarty->assign('smartyVersion', Smarty::SMARTY_VERSION);

        $smarty->display('home.tpl');
    }
}
