<?php

declare(strict_types=1);

namespace App\Dtos;

use App\Entities\Item;
use App\Exceptions\ValidationException;

final class ItemDto
{
    public function __construct(
        public string $title,
        public int $pages,
        public int $subcats,
        public int $files,
    ) {}

    public static function fromBody(array $body): self
    {
        $errors = [];

        if (! isset($body['title']) || ! is_string($body['title']) || trim($body['title']) === '') {
            $errors['title'][] = 'Title must be a non-empty string.';
        }

        foreach (['pages', 'subcats', 'files'] as $field) {
            if (! array_key_exists($field, $body) || filter_var($body[$field], FILTER_VALIDATE_INT) === false) {
                $errors[$field][] = ucfirst($field) . ' must be an integer.';
            } elseif ((int) $body[$field] < 0) {
                $errors[$field][] = ucfirst($field) . ' must not be negative.';
            }
        }

        if ($errors !== []) {
            throw new ValidationException($errors);
        }

        return new self(
            title: trim((string) $body['title']),
            pages: (int) $body['pages'],
            subcats: (int) $body['subcats'],
            files: (int) $body['files'],
        );
    }

    public static function forUpdate(array $body, Item $current): self
    {
        return self::fromBody(array_replace([
            'title' => $current->title,
            'pages' => $current->pages,
            'subcats' => $current->subcats,
            'files' => $current->files,
        ], $body));
    }
}
