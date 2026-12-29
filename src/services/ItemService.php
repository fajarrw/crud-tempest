<?php

declare(strict_types=1);

namespace App\Services;

use App\Dtos\ItemDto;
use App\Entities\Item;
use App\Exceptions\ItemNotFoundException;
use App\Repositories\ItemRepository;

final readonly class ItemService
{
    public function __construct(private ItemRepository $repository) {}

    public function all(): array
    {
        return $this->repository->all();
    }

    public function get(int $id): Item
    {
        return $this->repository->find($id) ?? throw new ItemNotFoundException($id);
    }

    public function create(ItemDto $dto): Item
    {
        $item = new Item(title: $dto->title, pages: $dto->pages, subcats: $dto->subcats, files: $dto->files);
        $item->id = $this->repository->create($item);

        return $item;
    }

    public function update(Item $item, ItemDto $dto): Item
    {
        $id = $item->id ?? throw new \LogicException('Cannot update an item without an ID.');
        $item->title = $dto->title;
        $item->pages = $dto->pages;
        $item->subcats = $dto->subcats;
        $item->files = $dto->files;

        $this->repository->update($id, $item);

        return $item;
    }

    public function delete(int $id): void
    {
        $this->get($id);
        $this->repository->delete($id);
    }
}
