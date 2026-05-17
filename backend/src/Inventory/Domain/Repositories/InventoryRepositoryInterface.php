<?php

declare(strict_types=1);


namespace Inventory\Inventory\Domain\Repositories;

use Inventory\Inventory\Domain\Entities\InventoryEntry;

interface InventoryRepositoryInterface
{
    public function getByProductLocation(string $productId, string $locationId): ?InventoryEntry;

    public function upsertAvailable(string $productId, string $locationId, int $available): void;

    public function incrementAvailable(string $productId, string $locationId, int $quantity): void;

    public function decrementAvailable(string $productId, string $locationId, int $quantity): void;

    public function incrementReserved(string $productId, string $locationId, int $quantity): void;

    public function decrementReserved(string $productId, string $locationId, int $quantity): void;

    public function listByLocation(?string $locationId, int $perPage = 15): array;
}
