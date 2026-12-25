<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class CategoryRepository
{
    public function __construct(private PDO $pdo) {}

    /**
     * Возвращает категории с тремя последними опубликованными статьями.
     * Ранжирование в SQL позволяет получить данные одним запросом вместо N+1.
     */
    public function findWithLatestArticles(): array
    {
        $sql = <<<'SQL'
            SELECT
                c.id,
                c.name,
                c.slug,
                c.description,
                latest.article_id,
                latest.article_title,
                latest.article_slug,
                latest.article_description,
                latest.article_image,
                latest.article_published_at,
                latest.article_views
            FROM categories c
            LEFT JOIN (
                SELECT
                    ranked.category_id,
                    ranked.article_id,
                    ranked.article_title,
                    ranked.article_slug,
                    ranked.article_description,
                    ranked.article_image,
                    ranked.article_published_at,
                    ranked.article_views
                FROM (
                    SELECT
                        ac.category_id,
                        a.id AS article_id,
                        a.title AS article_title,
                        a.slug AS article_slug,
                        a.description AS article_description,
                        a.image AS article_image,
                        a.published_at AS article_published_at,
                        a.views AS article_views,
                        ROW_NUMBER() OVER (
                            PARTITION BY ac.category_id
                            ORDER BY a.published_at DESC, a.id DESC
                        ) AS article_rank
                    FROM article_categories ac
                    INNER JOIN articles a ON a.id = ac.article_id
                    WHERE a.status = 'published'
                ) ranked
                WHERE ranked.article_rank <= 3
            ) latest ON latest.category_id = c.id
            WHERE EXISTS (
                SELECT 1
                FROM article_categories ac
                INNER JOIN articles a ON a.id = ac.article_id
                WHERE ac.category_id = c.id AND a.status = 'published'
            )
            ORDER BY c.name, latest.article_published_at DESC, latest.article_id DESC
            SQL;

        $rows = $this->pdo->query($sql)->fetchAll();
        $categories = [];

        foreach ($rows as $row)
        {
            $categoryId = (int) $row['id'];

            if (!isset($categories[$categoryId]))
            {
                $categories[$categoryId] = [
                    "id"          => $categoryId,
                    "name"        => $row["name"],
                    "slug"        => $row["slug"],
                    "description" => $row["description"],
                    "articles"    => [],
                ];
            }

            if ($row["article_id"] !== null) {
                $categories[$categoryId]["articles"][] = [
                    "id"           => (int) $row["article_id"],
                    "title"        => $row["article_title"],
                    "slug"         => $row["article_slug"],
                    "description"  => $row["article_description"],
                    "image"        => $row["article_image"],
                    "published_at" => $row["article_published_at"],
                    "views"        => (int) $row["article_views"],
                ];
            }
        }

        return array_values($categories);
    }

    public function findBySlug(string $slug): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name, slug, description FROM categories WHERE slug = :slug LIMIT 1'
        );

        $statement->execute(["slug" => $slug]);
        $category = $statement->fetch();
        return $category ?: null;
    }
}
