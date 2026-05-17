<?php

declare(strict_types=1);


namespace Inventory\Products\Application\UseCases;

use Inventory\Products\Domain\Repositories\ProductRepositoryInterface;

final class ListProducts
{
    public function __construct(private readonly ProductRepositoryInterface $products)
    {
    }

    public function execute(array $filters = [], int $perPage = 15): array
    {
        return $this->products->paginate($filters, $perPage);
    }
}
