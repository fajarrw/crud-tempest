<?php

declare(strict_types=1);

namespace App\Exceptions;

use InvalidArgumentException;

final class ValidationException extends InvalidArgumentException
{
    public function __construct(public readonly array $errors)
    {
        parent::__construct('The request data is invalid.');
    }
}
