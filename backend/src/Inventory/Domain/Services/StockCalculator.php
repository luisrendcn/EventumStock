<?php

declare(strict_types=1);


namespace Inventory\Inventory\Domain\Services;

use Inventory\Inventory\Domain\Exceptions\InsufficientStockException;
use Inventory\Inventory\Domain\Exceptions\NegativeStockException;

final class StockCalculator
{
    public function assertCanDecrease(int $available, int $quantity): void
    {
        if ($quantity <= 0) {
            throw new NegativeStockException();
        }

        if ($available < $quantity) {
            throw new InsufficientStockException();
        }
    }

    public function add(int $available, int $quantity): int
    {
        $result = $available + $quantity;

        if ($result < 0) {
            throw new NegativeStockException();
        }

        return $result;
    }

    public function subtract(int $available, int $quantity): int
    {
        $this->assertCanDecrease($available, $quantity);

        return $available - $quantity;
    }
}
