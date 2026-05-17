<?php

declare(strict_types=1);


namespace Inventory\Inventory\Application\UseCases;

use Inventory\Inventory\Domain\Repositories\StockMovementRepositoryInterface;

final class GetMovementHistory
{
    public function __construct(private readonly StockMovementRepositoryInterface $movements)
    {
    }

    public function execute(array $filters = [], int $perPage = 15): array
    {
        return $this->movements->history($filters, $perPage);
    }
}
