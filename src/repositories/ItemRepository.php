<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Entities\Item;
use Tempest\Database\Database;
use Tempest\Database\Query;

final readonly class ItemRepository
{
    public function __construct(private Database $database) {}

    public function all(): array
    {
        $rows = $this->database->fetch(new Query(
            sql: 'SELECT cat_id, cat_title, cat_pages, cat_subcats, cat_files FROM category ORDER BY cat_id',
        ));

        return array_map(Item::fromRow(...), $rows);
    }

    public function find(int $id): ?Item
    {
        $row = $this->database->fetchFirst(new Query(
            sql: 'SELECT cat_id, cat_title, cat_pages, cat_subcats, cat_files FROM category WHERE cat_id = ?',
            bindings: [$id],
        ));

        return $row === null ? null : Item::fromRow($row);
    }

    public function create(Item $item): int
    {
        $this->database->execute(new Query(
            sql: 'INSERT INTO category (cat_title, cat_pages, cat_subcats, cat_files) VALUES (?, ?, ?, ?)',
            bindings: [$item->title, $item->pages, $item->subcats, $item->files],
        ));

        $id = $this->database->getLastInsertId();

        if ($id === null) {
            throw new \RuntimeException('Failed to retrieve inserted item ID.');
        }

        return $id->value;
    }

    public function update(int $id, Item $item): void
    {
        $this->database->execute(new Query(
            sql: 'UPDATE category SET cat_title = ?, cat_pages = ?, cat_subcats = ?, cat_files = ? WHERE cat_id = ?',
            bindings: [$item->title, $item->pages, $item->subcats, $item->files, $id],
        ));
    }

    public function delete(int $id): void
    {
        $this->database->execute(new Query(
            sql: 'DELETE FROM category WHERE cat_id = ?',
            bindings: [$id],
        ));
    }
}
