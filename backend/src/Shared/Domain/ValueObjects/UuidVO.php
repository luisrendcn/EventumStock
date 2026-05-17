<?php

declare(strict_types=1);


namespace Inventory\Shared\Domain\ValueObjects;

use InvalidArgumentException;

abstract readonly class UuidVO
{
    public function __construct(public string $value)
    {
        if (! preg_match('/^[0-9a-fA-F-]{36}$/', $value)) {
            throw new InvalidArgumentException('Invalid UUID value.');
        }
    }

    public function equals(self $other): bool
    {
        return strtolower($this->value) === strtolower($other->value);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
