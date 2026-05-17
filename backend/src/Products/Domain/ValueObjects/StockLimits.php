<?php

declare(strict_types=1);


namespace Inventory\Products\Domain\ValueObjects;

use InvalidArgumentException;

final readonly class StockLimits
{
    public function __construct(public int $min, public int $max)
    {
        if ($min < 0 || $max < $min) {
            throw new InvalidArgumentException('Invalid stock limits.');
        }
    }
}
