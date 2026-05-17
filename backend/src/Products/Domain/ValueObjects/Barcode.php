<?php

declare(strict_types=1);


namespace Inventory\Products\Domain\ValueObjects;

use InvalidArgumentException;

final readonly class Barcode
{
    public function __construct(public ?string $value)
    {
        if ($value !== null && trim($value) === '') {
            throw new InvalidArgumentException('Invalid barcode.');
        }
    }
}
