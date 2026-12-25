<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\ArticleRepository;
use App\View;

final class ArticleController
{
    private const VIEW_COUNT_INTERVAL = 1800; // 30 минут

    public function __construct(
        private readonly ArticleRepository $articles,
        private readonly View              $view
    ) {}

    public function show(string $slug): void
    {
        $article = $this->articles->findPublishedBySlug($slug);
        if ($article === null) 
        {
            http_response_code(404);
            
            $this->view->render("404.tpl", [
                "pageTitle" => "Страница не найдена"
            ]);
            return;
        }

        if ($this->shouldCountView((int) $article["id"]))
        {
            $this->articles->incrementViews((int) $article["id"]);
            $article["views"] = (int) $article["views"] + 1;
        }

        $this->view->render("article.tpl", [
            "pageTitle"       => $article["title"],
            "article"         => $article,
            "categories"      => $this->articles->findCategories((int) $article["id"]),
            "relatedArticles" => $this->articles->findRelated((int) $article["id"]),
        ]);
    }
    
    private function shouldCountView(int $articleId): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE)
        {
            ini_set("session.use_strict_mode", "1");
            ini_set("session.use_only_cookies", "1");

            session_set_cookie_params([
                "lifetime" => 0,
                "path"     => "/",
                "secure"   => isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
                "httponly" => true,
                "samesite" => "Lax",
            ]);

            if (!session_start()) return true;
        }

        $now   = time();
        $views = $_SESSION["article_views"] ?? [];

        if (!is_array($views)) $views = [];
        
        foreach ($views as $viewedArticleId => $viewedAt) 
        {
            if (!is_int($viewedAt) || $viewedAt <= $now - self::VIEW_COUNT_INTERVAL)
                unset($views[$viewedArticleId]);
        }

        $key = (string) $articleId;
        $lastViewedAt = $views[$key] ?? null;

        if (is_int($lastViewedAt) && $lastViewedAt > $now - self::VIEW_COUNT_INTERVAL)
        {
            $_SESSION["article_views"] = $views;
            return false;
        }

        $views[$key] = $now;
        $_SESSION["article_views"] = $views;

        return true;
    }
}
