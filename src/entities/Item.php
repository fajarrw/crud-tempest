<?php

declare(strict_types=1);

namespace App\Entities;

final class Item
{
    public function __construct(
        public ?int $id = null,
        public string $title = '',
        public int $pages = 0,
        public int $subcats = 0,
        public int $files = 0,
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'pages' => $this->pages,
            'subcats' => $this->subcats,
            'files' => $this->files,
        ];
    }

    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['cat_id'],
            title: (string) $row['cat_title'],
            pages: (int) $row['cat_pages'],
            subcats: (int) $row['cat_subcats'],
            files: (int) $row['cat_files'],
        );
    }
}
