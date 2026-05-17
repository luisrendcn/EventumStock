<?php

declare(strict_types=1);


namespace Inventory\Expiration\Infrastructure\Persistence;

use DateTimeImmutable;
use Inventory\Expiration\Domain\Entities\Batch;
use Inventory\Expiration\Domain\Repositories\BatchRepositoryInterface;
use Inventory\Expiration\Infrastructure\Persistence\Models\BatchModel;

final class EloquentBatchRepository implements BatchRepositoryInterface
{
    public function create(Batch $batch): Batch
    {
        BatchModel::query()->create([
            'id' => $batch->id,
            'product_id' => $batch->productId,
            'location_id' => $batch->locationId,
            'quantity' => $batch->quantity,
            'expiration_date' => $batch->expirationDate->format('Y-m-d'),
            'entry_date' => $batch->entryDate->format('Y-m-d'),
            'discount_pct' => $batch->discountPct,
            'created_at' => now(),
        ]);

        return $batch;
    }

    public function expiringWithin(int $days): array
    {
        return BatchModel::query()->whereDate('expiration_date', '<=', now()->addDays($days))->orderBy('expiration_date')->get()->map(fn ($m) => $this->toDomain($m))->all();
    }

    public function expired(): array
    {
        return BatchModel::query()->whereDate('expiration_date', '<', now())->orderBy('expiration_date')->get()->map(fn ($m) => $this->toDomain($m))->all();
    }

    public function updateDiscount(string $batchId, float $discountPct): void
    {
        BatchModel::query()->whereKey($batchId)->update(['discount_pct' => $discountPct]);
    }

    private function toDomain(BatchModel $model): Batch
    {
        return new Batch($model->id, $model->product_id, $model->location_id, (int) $model->quantity, new DateTimeImmutable($model->expiration_date->format('Y-m-d')), new DateTimeImmutable($model->entry_date->format('Y-m-d')), (float) $model->discount_pct);
    }
}
