<?php

declare(strict_types=1);

namespace App;

use App\Controllers\ArticleController;
use App\Controllers\CategoryController;
use App\Controllers\HomeController;
use App\Database\Connection;
use App\Repositories\ArticleRepository;
use App\Repositories\CategoryRepository;
use App\Routing\Router;
use Smarty\Smarty;
use Throwable;

final class Bootstrap
{
    public function run(): void
    {
        $this->sendSecurityHeaders();

        try {
            $root = dirname(__DIR__);
            $smarty = new Smarty();
            $smarty->setTemplateDir($root . '/resources/templates');
            $smarty->setCompileDir($root . '/storage/compile');
            $smarty->setCacheDir($root . '/storage/cache');
            $smarty->setConfigDir($root . '/config');

            $pdo = Connection::create();
            $view = new View($smarty);
            $categories = new CategoryRepository($pdo);
            $articles = new ArticleRepository($pdo);

            $router = new Router();

            $router->get('/', static function () use ($categories, $view): void {
                (new HomeController($categories, $view))->index();
            });

            $router->get('/category/{slug}', static function (string $slug) use ($categories, $articles, $view): void {
                (new CategoryController($categories, $articles, $view))->show($slug);
            });

            $router->get('/article/{slug}', static function (string $slug) use ($articles, $view): void {
                (new ArticleController($articles, $view))->show($slug);
            });

            $router->dispatch(
                $_SERVER['REQUEST_METHOD'] ?? 'GET',
                $_SERVER['REQUEST_URI'] ?? '/',
                static function () use ($view): void {
                    $view->render('404.tpl', ['pageTitle' => 'Страница не найдена']);
                }
            );
        } catch (Throwable $exception) {
            error_log($exception->__toString());
            http_response_code(500);
            if (getenv('APP_DEBUG') === '1' && getenv('APP_ENV') !== 'production') {
                echo 'Внутренняя ошибка: ' . htmlspecialchars(
                        $exception->getMessage(),
                        ENT_QUOTES | ENT_SUBSTITUTE,
                        'UTF-8'
                    );
                return;
            }

            echo 'Внутренняя ошибка сервера. Проверьте подключение к базе данных и логи приложения.';
        }
    }

    private function sendSecurityHeaders(): void
    {
        if (headers_sent()) {
            return;
        }

        header('Content-Type: text/html; charset=UTF-8');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        header(
            "Content-Security-Policy: default-src 'self'; "
            . "base-uri 'self'; form-action 'self'; frame-ancestors 'none'; object-src 'none'; "
            . "img-src 'self' https: data:; "
            . "style-src 'self' https://cdn.jsdelivr.net; "
            . "script-src 'self'"
        );
    }
}
