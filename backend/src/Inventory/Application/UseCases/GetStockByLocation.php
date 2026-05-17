<?php

declare(strict_types=1);


namespace Inventory\Inventory\Application\UseCases;

use Inventory\Inventory\Domain\Repositories\InventoryRepositoryInterface;

final class GetStockByLocation
{
    public function __construct(private readonly InventoryRepositoryInterface $inventory)
    {
    }

    public function execute(?string $locationId, int $perPage = 15): array
    {
        return $this->inventory->listByLocation($locationId, $perPage);
    }
}
