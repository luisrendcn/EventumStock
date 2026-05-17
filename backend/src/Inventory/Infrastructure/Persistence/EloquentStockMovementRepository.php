<?php

declare(strict_types=1);


namespace Inventory\Inventory\Infrastructure\Persistence;

use Inventory\Inventory\Domain\Entities\StockMovement;
use Inventory\Inventory\Domain\Repositories\StockMovementRepositoryInterface;
use Inventory\Inventory\Infrastructure\Persistence\Models\StockMovementModel;

final class EloquentStockMovementRepository implements StockMovementRepositoryInterface
{
    public function create(StockMovement $movement): void
    {
        StockMovementModel::query()->create([
            'id' => (string) str()->uuid(),
            'product_id' => $movement->productId,
            'location_id' => $movement->locationId,
            'user_id' => $movement->userId,
            'batch_id' => $movement->batchId,
            'type' => $movement->type->value,
            'quantity' => $movement->quantity->value,
            'reason' => $movement->reason,
            'transfer_ref' => $movement->transferRef,
            'created_at' => now(),
        ]);
    }

    public function history(array $filters, int $perPage = 15): array
    {
        return StockMovementModel::query()
            ->when($filters['product_id'] ?? null, fn ($query, $value) => $query->where('product_id', $value))
            ->when($filters['location_id'] ?? null, fn ($query, $value) => $query->where('location_id', $value))
            ->when($filters['user_id'] ?? null, fn ($query, $value) => $query->where('user_id', $value))
            ->when($filters['type'] ?? null, fn ($query, $value) => $query->where('type', $value))
            ->when($filters['date_from'] ?? null, fn ($query, $value) => $query->whereDate('created_at', '>=', $value))
            ->when($filters['date_to'] ?? null, fn ($query, $value) => $query->whereDate('created_at', '<=', $value))
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->toArray();
    }

    public function countOutMovements(string $productId, string $locationId, int $days): int
    {
        return StockMovementModel::query()
            ->where('product_id', $productId)
            ->where('location_id', $locationId)
            ->where('type', 'OUT')
            ->where('created_at', '>=', now()->subDays($days))
            ->count();
    }

    public function sumOutQuantity(string $productId, string $locationId, int $days): int
    {
        return (int) StockMovementModel::query()
            ->where('product_id', $productId)
            ->where('location_id', $locationId)
            ->where('type', 'OUT')
            ->where('created_at', '>=', now()->subDays($days))
            ->sum('quantity');
    }
}
