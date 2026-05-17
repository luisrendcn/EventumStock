<?php

declare(strict_types=1);


namespace Tests\Unit\Domain;

use DateTimeImmutable;
use Inventory\Expiration\Domain\Services\DiscountCalculator;
use PHPUnit\Framework\TestCase;

final class DiscountCalculatorTest extends TestCase
{
    public function test_it_applies_fefo_discount_by_expiration_proximity(): void
    {
        $calculator = new DiscountCalculator();

        self::assertSame(40.0, $calculator->calculate(new DateTimeImmutable('2026-05-20'), new DateTimeImmutable('2026-05-17')));
        self::assertSame(100.0, $calculator->calculate(new DateTimeImmutable('2026-05-16'), new DateTimeImmutable('2026-05-17')));
    }
}
