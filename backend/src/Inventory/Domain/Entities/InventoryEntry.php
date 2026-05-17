<?php

declare(strict_types=1);


namespace Inventory\Inventory\Domain\Entities;

use Inventory\Inventory\Domain\Exceptions\NegativeStockException;

final class InventoryEntry
{
    public function __construct(
        public readonly string $productId,
        public readonly string $locationId,
        private int $available,
        private int $reserved,
    ) {
        $this->guard();
    }

    public function available(): int
    {
        return $this->available;
    }

    public function reserved(): int
    {
        return $this->reserved;
    }

    public function increase(int $quantity): void
    {
        $this->available += $quantity;
        $this->guard();
    }

    public function decrease(int $quantity): void
    {
        $this->available -= $quantity;
        $this->guard();
    }

    private function guard(): void
    {
        if ($this->available < 0 || $this->reserved < 0) {
            throw new NegativeStockException();
        }
    }
}
