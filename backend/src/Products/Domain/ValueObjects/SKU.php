<?php

declare(strict_types=1);


namespace Inventory\Products\Domain\ValueObjects;

use InvalidArgumentException;

final readonly class SKU
{
    public function __construct(public string $value)
    {
        if ($value === '' || strlen($value) > 50) {
            throw new InvalidArgumentException('Invalid SKU.');
        }
    }
}
