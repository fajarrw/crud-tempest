<?php

declare(strict_types=1);

namespace Tests;

use App\Dtos\ItemDto;
use App\Entities\Item;
use App\Exceptions\ValidationException;
use PHPUnit\Framework\TestCase;

final class ItemDtoTest extends TestCase
{
    public function test_partial_update_keeps_fields_that_were_not_provided(): void
    {
        $item = new Item(id: 1, title: 'Existing', pages: 4, subcats: 2, files: 3);

        $dto = ItemDto::forUpdate(['title' => 'Updated'], $item);

        self::assertSame('Updated', $dto->title);
        self::assertSame(4, $dto->pages);
        self::assertSame(2, $dto->subcats);
        self::assertSame(3, $dto->files);
    }

    public function test_invalid_input_reports_field_errors(): void
    {
        try {
            ItemDto::fromBody(['title' => '', 'pages' => -1, 'subcats' => 0, 'files' => 0]);
            self::fail('Expected validation to fail.');
        } catch (ValidationException $exception) {
            self::assertArrayHasKey('title', $exception->errors);
            self::assertArrayHasKey('pages', $exception->errors);
        }
    }
}
