<?php

declare(strict_types=1);


namespace Inventory\Inventory\Domain\ValueObjects;

use InvalidArgumentException;

final readonly class Quantity
{
    public function __construct(public int $value)
    {
        if ($value <= 0) {
            throw new InvalidArgumentException('Quantity must be greater than zero.');
        }
    }
}
