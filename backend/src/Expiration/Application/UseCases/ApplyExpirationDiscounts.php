<?php

declare(strict_types=1);


namespace Inventory\Expiration\Application\UseCases;

use Inventory\Expiration\Domain\Repositories\BatchRepositoryInterface;
use Inventory\Expiration\Domain\Services\DiscountCalculator;

final class ApplyExpirationDiscounts
{
    public function __construct(
        private readonly BatchRepositoryInterface $batches,
        private readonly DiscountCalculator $calculator = new DiscountCalculator(),
    ) {
    }

    public function execute(int $days = 15): int
    {
        $updated = 0;

        foreach ($this->batches->expiringWithin($days) as $batch) {
            $this->batches->updateDiscount($batch->id, $this->calculator->calculate($batch->expirationDate));
            $updated++;
        }

        return $updated;
    }
}
