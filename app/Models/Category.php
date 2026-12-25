<?php

declare(strict_types=1);

namespace App\Models;

final class Category
{
    public int    $id;
    public string $name;
    public string $slug;
    public ?string $description;

    /** @var Article[] */
    public array $articles;

    /**
     * @param Article[] $articles
     */
    public function __construct(
        int     $id,
        string  $name,
        string  $slug,
        ?string $description = null,
        array   $articles = []
    ) {
        $this->id          = $id;
        $this->name        = $name;
        $this->slug        = $slug;
        $this->description = $description;
        $this->articles    = $articles;
    }

    public static function fromArray(array $data): self
    {
        $articles = [];
        foreach (($data['articles'] ?? []) as $article)
            $articles[] = $article instanceof Article ? $article : Article::fromArray($article);

        return new self(
            id:          (int) ($data['id'] ?? 0),
            name:        (string) ($data['name'] ?? ''),
            slug:        (string) ($data['slug'] ?? ''),
            description: isset($data['description']) ? (string) $data['description'] : null,
            articles:    $articles
        );
    }
}
