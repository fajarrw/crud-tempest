<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

final class ItemNotFoundException extends RuntimeException
{
    public function __construct(int $id)
    {
        parent::__construct("Item {$id} was not found.");
    }
}
