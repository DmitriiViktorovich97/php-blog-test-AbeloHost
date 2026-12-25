<?php

declare(strict_types=1);

use App\Controllers\ArticleController;
use App\Controllers\CategoryController;
use App\Controllers\HomeController;
use App\Repositories\ArticleRepository;
use App\Repositories\CategoryRepository;
use App\Routing\Router;
use App\View;

return static function (
    Router             $router,
    CategoryRepository $categories,
    ArticleRepository  $articles,
    View $view
): void {
    $router->get("/", static function () use ($categories, $view): void {
        (new HomeController($categories, $view))->index();
    });

    $router->get("/category/{slug}", static function (string $slug) use ($categories, $articles, $view): void {
        (new CategoryController($categories, $articles, $view))->show($slug);
    });

    $router->get("/article/{slug}", static function (string $slug) use ($articles, $view): void {
        (new ArticleController($articles, $view))->show($slug);
    });
};
