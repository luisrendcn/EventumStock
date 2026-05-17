<?php

declare(strict_types=1);


namespace Inventory\Predictions\Infrastructure\Persistence;

use Illuminate\Support\Facades\DB;
use Inventory\Predictions\Domain\Repositories\PredictionRepositoryInterface;

final class EloquentPredictionRepository implements PredictionRepositoryInterface
{
    public function upsert(string $productId, string $locationId, float $avgDailyConsumption, ?int $daysUntilStockout, bool $isReliable): void
    {
        DB::table('predictions')->upsert([
            'id' => (string) str()->uuid(),
            'product_id' => $productId,
            'location_id' => $locationId,
            'avg_daily_consumption' => $avgDailyConsumption,
            'days_until_stockout' => $daysUntilStockout,
            'is_reliable' => $isReliable,
            'calculated_at' => now(),
        ], ['product_id', 'location_id'], ['avg_daily_consumption', 'days_until_stockout', 'is_reliable', 'calculated_at']);
    }

    public function byLocation(?string $locationId): array
    {
        return DB::table('predictions')->when($locationId, fn ($query) => $query->where('location_id', $locationId))->orderBy('days_until_stockout')->get()->toArray();
    }
}
