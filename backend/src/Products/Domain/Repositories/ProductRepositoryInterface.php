<?php

declare(strict_types=1);


namespace Inventory\Products\Domain\Repositories;

use Inventory\Products\Domain\Entities\Product;

interface ProductRepositoryInterface
{
    public function save(Product $product): Product;

    public function update(Product $product): Product;

    public function findById(string $id): ?Product;

    public function findByBarcode(string $barcode): ?Product;

    public function existsByBarcode(string $barcode, ?string $exceptId = null): bool;

    public function deactivate(string $id): void;

    public function paginate(array $filters, int $perPage = 15): array;
}
