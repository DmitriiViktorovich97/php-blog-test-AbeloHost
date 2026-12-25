<?php

declare(strict_types=1);

namespace App\Models;

final class Article
{
    public int     $id;
    public string  $title;
    public string  $slug;
    public string  $description;
    public ?string $content;
    public string  $image;
    public ?string $published_at;
    public int $views;

    public function __construct(
        int     $id,
        string  $title,
        string  $slug,
        string  $description,
        string  $image,
        ?string $publishedAt = null,
        int     $views = 0,
        ?string $content = null
    ) {
        $this->id           = $id;
        $this->title        = $title;
        $this->slug         = $slug;
        $this->description  = $description;
        $this->image        = $image;
        $this->published_at = $publishedAt;
        $this->views        = $views;
        $this->content      = $content;
    }

    /**
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id:          (int) ($data["id"] ?? 0),
            title:       (string) ($data["title"] ?? ""),
            slug:        (string) ($data["slug"] ?? ""),
            description: (string) ($data["description"] ?? ""),
            image:       (string) ($data["image"] ?? ""),
            publishedAt: isset($data["published_at"]) ? (string) $data["published_at"] : null,
            views:       (int) ($data["views"] ?? 0),
            content:     isset($data["content"]) ? (string) $data["content"] : null
        );
    }
}
