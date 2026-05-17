<?php

declare(strict_types=1);


namespace Inventory\Predictions\Application\UseCases;

use Inventory\Inventory\Domain\Repositories\InventoryRepositoryInterface;
use Inventory\Inventory\Domain\Repositories\StockMovementRepositoryInterface;
use Inventory\Predictions\Domain\Repositories\PredictionRepositoryInterface;
use Inventory\Predictions\Domain\Services\StockoutPredictor;

final class CalculatePredictions
{
    public function __construct(
        private readonly PredictionRepositoryInterface $predictions,
        private readonly InventoryRepositoryInterface $inventory,
        private readonly StockMovementRepositoryInterface $movements,
        private readonly StockoutPredictor $predictor = new StockoutPredictor(),
    ) {
    }

    public function execute(array $items = [], int $days = 30): int
    {
        $count = 0;

        foreach ($items as $item) {
            $entry = $this->inventory->getByProductLocation($item['product_id'], $item['location_id']);
            $movementCount = $this->movements->countOutMovements($item['product_id'], $item['location_id'], $days);
            $quantity = $this->movements->sumOutQuantity($item['product_id'], $item['location_id'], $days);
            $result = $this->predictor->calculate($entry?->available() ?? 0, $quantity, $days, $movementCount);
            $this->predictions->upsert($item['product_id'], $item['location_id'], $result['avg_daily_consumption'], $result['days_until_stockout'], $result['is_reliable']);
            $count++;
        }

        return $count;
    }
}
