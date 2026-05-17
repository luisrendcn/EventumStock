<?php

declare(strict_types=1);


namespace Tests\Unit\Domain;

use Inventory\Inventory\Domain\Exceptions\InsufficientStockException;
use Inventory\Inventory\Domain\Services\StockCalculator;
use PHPUnit\Framework\TestCase;

final class StockCalculatorTest extends TestCase
{
    public function test_it_prevents_negative_stock(): void
    {
        $this->expectException(InsufficientStockException::class);

        (new StockCalculator())->subtract(3, 4);
    }

    public function test_it_subtracts_when_stock_is_enough(): void
    {
        self::assertSame(6, (new StockCalculator())->subtract(10, 4));
    }
}
