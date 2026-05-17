<?php

declare(strict_types=1);


namespace Inventory\Inventory\Domain\Repositories;

use Inventory\Inventory\Domain\Entities\StockMovement;

interface StockMovementRepositoryInterface
{
    public function create(StockMovement $movement): void;

    public function history(array $filters, int $perPage = 15): array;

    public function countOutMovements(string $productId, string $locationId, int $days): int;

    public function sumOutQuantity(string $productId, string $locationId, int $days): int;
}
