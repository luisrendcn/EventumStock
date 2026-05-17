<?php

declare(strict_types=1);


namespace Inventory\Expiration\Domain\Services;

use DateTimeImmutable;

final class DiscountCalculator
{
    public function calculate(DateTimeImmutable $expirationDate, DateTimeImmutable $today = new DateTimeImmutable()): float
    {
        $days = (int) $today->diff($expirationDate)->format('%r%a');

        return match (true) {
            $days < 0 => 100.0,
            $days <= 3 => 40.0,
            $days <= 7 => 25.0,
            $days <= 15 => 10.0,
            default => 0.0,
        };
    }
}
