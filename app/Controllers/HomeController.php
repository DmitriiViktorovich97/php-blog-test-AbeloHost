<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CategoryRepository;
use App\View;

final class HomeController
{
    public function __construct(
        private readonly CategoryRepository $categories, 
        private readonly View               $view
    ) {}

    public function index(): void
    {
        $this->view->render("home.tpl", [
            "pageTitle"  => "Главная — Блог",
            "categories" => $this->categories->findWithLatestArticles(),
        ]);
    }
}
