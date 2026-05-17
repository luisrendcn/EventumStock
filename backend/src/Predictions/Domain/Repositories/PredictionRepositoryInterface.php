<?php

declare(strict_types=1);


namespace Inventory\Predictions\Domain\Repositories;

interface PredictionRepositoryInterface
{
    public function upsert(string $productId, string $locationId, float $avgDailyConsumption, ?int $daysUntilStockout, bool $isReliable): void;

    public function byLocation(?string $locationId): array;
}
