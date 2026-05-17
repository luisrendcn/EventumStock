<?php

declare(strict_types=1);


namespace Inventory\Products\Application\UseCases;

use Inventory\Products\Domain\Entities\Product;
use Inventory\Products\Domain\Repositories\ProductRepositoryInterface;

final class GetProductByBarcode
{
    public function __construct(private readonly ProductRepositoryInterface $products)
    {
    }

    public function execute(string $barcode): ?Product
    {
        return $this->products->findByBarcode($barcode);
    }
}
