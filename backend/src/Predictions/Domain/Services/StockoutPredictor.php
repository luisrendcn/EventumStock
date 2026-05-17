<?php

declare(strict_types=1);


namespace Inventory\Predictions\Domain\Services;

final class StockoutPredictor
{
    public function calculate(int $available, int $totalOutQuantity, int $days, int $movementCount, int $minimumMovements = 3): array
    {
        if ($movementCount < $minimumMovements || $days <= 0 || $totalOutQuantity <= 0) {
            return ['avg_daily_consumption' => 0.0, 'days_until_stockout' => null, 'is_reliable' => false];
        }

        $avg = round($totalOutQuantity / $days, 2);

        return [
            'avg_daily_consumption' => $avg,
            'days_until_stockout' => $avg > 0 ? (int) floor($available / $avg) : null,
            'is_reliable' => true,
        ];
    }
}
