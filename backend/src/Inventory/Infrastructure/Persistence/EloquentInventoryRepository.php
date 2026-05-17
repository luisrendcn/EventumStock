<?php

declare(strict_types=1);


namespace Inventory\Inventory\Infrastructure\Persistence;

use Inventory\Inventory\Domain\Entities\InventoryEntry;
use Inventory\Inventory\Domain\Repositories\InventoryRepositoryInterface;
use Inventory\Inventory\Infrastructure\Persistence\Models\InventoryModel;

final class EloquentInventoryRepository implements InventoryRepositoryInterface
{
    public function getByProductLocation(string $productId, string $locationId): ?InventoryEntry
    {
        $model = InventoryModel::query()->where('product_id', $productId)->where('location_id', $locationId)->first();

        return $model ? new InventoryEntry($model->product_id, $model->location_id, (int) $model->qty_available, (int) $model->qty_reserved) : null;
    }

    public function upsertAvailable(string $productId, string $locationId, int $available): void
    {
        InventoryModel::query()->updateOrCreate(
            ['product_id' => $productId, 'location_id' => $locationId],
            ['qty_available' => $available, 'updated_at' => now()]
        );
    }

    public function incrementAvailable(string $productId, string $locationId, int $quantity): void
    {
        $model = InventoryModel::query()->firstOrCreate(['product_id' => $productId, 'location_id' => $locationId], ['qty_available' => 0, 'qty_reserved' => 0, 'updated_at' => now()]);
        $model->increment('qty_available', $quantity, ['updated_at' => now()]);
    }

    public function decrementAvailable(string $productId, string $locationId, int $quantity): void
    {
        InventoryModel::query()->where('product_id', $productId)->where('location_id', $locationId)->decrement('qty_available', $quantity, ['updated_at' => now()]);
    }

    public function incrementReserved(string $productId, string $locationId, int $quantity): void
    {
        InventoryModel::query()->where('product_id', $productId)->where('location_id', $locationId)->increment('qty_reserved', $quantity, ['updated_at' => now()]);
    }

    public function decrementReserved(string $productId, string $locationId, int $quantity): void
    {
        InventoryModel::query()->where('product_id', $productId)->where('location_id', $locationId)->decrement('qty_reserved', $quantity, ['updated_at' => now()]);
    }

    public function listByLocation(?string $locationId, int $perPage = 15): array
    {
        return InventoryModel::query()
            ->when($locationId, fn ($query) => $query->where('location_id', $locationId))
            ->orderBy('updated_at', 'desc')
            ->paginate($perPage)
            ->toArray();
    }
}
