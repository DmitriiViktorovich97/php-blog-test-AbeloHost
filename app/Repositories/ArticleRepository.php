<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Article;
use App\Models\Category;
use PDO;

final class ArticleRepository
{
    public function __construct(private readonly PDO $pdo) {}

    /** @return Article[] */
    public function findLatestByCategory(int $categoryId, int $limit = 3): array
    {
        $statement = $this->pdo->prepare(
            'SELECT a.id, a.title, a.slug, a.description, a.image, a.published_at, a.views
             FROM articles a
             INNER JOIN article_categories ac ON ac.article_id = a.id
             WHERE ac.category_id = :category_id AND a.status = "published"
             ORDER BY a.published_at DESC, a.id DESC
             LIMIT :limit'
        );

        $statement->bindValue("category_id", $categoryId, PDO::PARAM_INT);
        $statement->bindValue("limit", $limit, PDO::PARAM_INT);
        $statement->execute();

        return array_map(
            static fn (array $row): Article => Article::fromArray($row),
            $statement->fetchAll()
        );
    }

    /**
     * @return array{items: Article[], total: int, pages: int, currentPage: int}
     */
    public function paginateByCategory(
        int $categoryId, string $sort, int $page, int $perPage = 6
    ): array
    {
        $orderBy = $sort === "views"
            ? "a.views DESC, a.published_at DESC, a.id DESC"
            : "a.published_at DESC, a.id DESC";

        $count = $this->pdo->prepare(
            'SELECT COUNT(*) FROM articles a
             INNER JOIN article_categories ac ON ac.article_id = a.id
             WHERE ac.category_id = :category_id AND a.status = "published"'
        );
        $count->execute(["category_id" => $categoryId]);
        $total = (int) $count->fetchColumn();
        $pages = max(1, (int) ceil($total / $perPage));

        if ($page > $pages)
        {
            return [
                "items"       => [],
                "total"       => $total,
                "pages"       => $pages,
                "currentPage" => $page,
            ];
        }

        $offset    = ($page - 1) * $perPage;
        $statement = $this->pdo->prepare(
            'SELECT a.id, a.title, a.slug, a.description, a.image, a.published_at, a.views
             FROM articles a
             INNER JOIN article_categories ac ON ac.article_id = a.id
             WHERE ac.category_id = :category_id AND a.status = "published"
             ORDER BY ' . $orderBy . '
             LIMIT :limit OFFSET :offset'
        );

        $statement->bindValue("category_id", $categoryId, PDO::PARAM_INT);
        $statement->bindValue("limit", $perPage, PDO::PARAM_INT);
        $statement->bindValue("offset", $offset, PDO::PARAM_INT);
        $statement->execute();

        return [
            "items" => array_map(
                static fn (array $row): Article => Article::fromArray($row),
                $statement->fetchAll()
            ),
            "total" => $total,
            "pages" => $pages,
            "currentPage" => $page,
        ];
    }

    public function findPublishedBySlug(string $slug): ?Article
    {
        $statement = $this->pdo->prepare(
            'SELECT a.id, a.title, a.slug, a.description, a.content, a.image, a.published_at, a.views
             FROM articles a WHERE a.slug = :slug AND a.status = "published" LIMIT 1'
        );
        $statement->execute(["slug" => $slug]);
        $article = $statement->fetch();

        return $article ? Article::fromArray($article) : null;
    }

    public function incrementViews(int $articleId): void
    {
        $statement = $this->pdo->prepare('UPDATE articles SET views = views + 1 WHERE id = :id');
        $statement->execute(["id" => $articleId]);
    }

    /** @return Article[] */
    public function findRelated(int $articleId, int $limit = 3): array
    {
        $statement = $this->pdo->prepare(
            'SELECT DISTINCT a.id, a.title, a.slug, a.description, a.image, a.published_at
             FROM articles a
             INNER JOIN article_categories related ON related.article_id = a.id
             WHERE related.category_id IN (
                 SELECT category_id FROM article_categories WHERE article_id = :category_article_id
             )
             AND a.id <> :excluded_id AND a.status = "published"
             ORDER BY a.published_at DESC, a.id DESC
             LIMIT :limit'
        );

        $statement->bindValue("category_article_id", $articleId, PDO::PARAM_INT);
        $statement->bindValue("excluded_id", $articleId, PDO::PARAM_INT);
        $statement->bindValue("limit", $limit, PDO::PARAM_INT);
        $statement->execute();

        return array_map(
            static fn (array $row): Article => Article::fromArray($row),
            $statement->fetchAll()
        );
    }

    /** @return Category[] */
    public function findCategories(int $articleId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT c.id, c.name, c.slug FROM categories c
             INNER JOIN article_categories ac ON ac.category_id = c.id
             WHERE ac.article_id = :article_id ORDER BY c.name'
        );

        $statement->execute(["article_id" => $articleId]);

        return array_map(
            static fn (array $row): Category => Category::fromArray($row),
            $statement->fetchAll()
        );
    }
}
