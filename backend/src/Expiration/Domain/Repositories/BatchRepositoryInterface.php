<?php

declare(strict_types=1);


namespace Inventory\Expiration\Domain\Repositories;

use Inventory\Expiration\Domain\Entities\Batch;

interface BatchRepositoryInterface
{
    public function create(Batch $batch): Batch;

    public function expiringWithin(int $days): array;

    public function expired(): array;

    public function updateDiscount(string $batchId, float $discountPct): void;
}
