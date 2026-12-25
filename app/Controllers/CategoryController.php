<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\ArticleRepository;
use App\Repositories\CategoryRepository;
use App\View;

final class CategoryController
{
    public function __construct(
        private readonly CategoryRepository $categories,
        private readonly ArticleRepository  $articles,
        private readonly View               $view
    ) {
    }

    public function show(string $slug): void
    {
        $category = $this->categories->findBySlug($slug);
        if ($category === null) 
        {
            http_response_code(404);
            $this->view->render("404.tpl", ["pageTitle" => "Страница не найдена"]);
            return;
        }

        $sort      = ($_GET["sort"] ?? "date") === "views" ? "views" : "date";
        $pageValue = $_GET["page"] ?? "1";
        
        $page = is_string($pageValue) && preg_match("/^[0-9]+$/D", $pageValue) === 1
            ? filter_var($pageValue, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]])
            : false;

        if ($page === false) 
        {
            http_response_code(404);
            $this->view->render("404.tpl", ["pageTitle" => "Страница не найдена"]);
            return;
        }

        $pagination = $this->articles->paginateByCategory((int) $category["id"], $sort, $page);

        if ($page > $pagination["pages"])
        {
            http_response_code(404);
            $this->view->render("404.tpl", ["pageTitle" => "Страница не найдена"]);
            return;
        }

        $this->view->render("category.tpl", [
            "pageTitle"  => $category["name"],
            "category"   => $category,
            "articles"   => $pagination["items"],
            "pagination" => $pagination,
            "sort"       => $sort,
        ]);
    }
}
