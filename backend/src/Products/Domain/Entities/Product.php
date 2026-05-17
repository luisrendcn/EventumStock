<?php

declare(strict_types=1);


namespace Inventory\Products\Domain\Entities;

use Inventory\Products\Domain\Exceptions\ProductAlreadyInactiveException;
use Inventory\Products\Domain\ValueObjects\Barcode;
use Inventory\Products\Domain\ValueObjects\ProductId;
use Inventory\Products\Domain\ValueObjects\SKU;
use Inventory\Products\Domain\ValueObjects\StockLimits;

final class Product
{
    public function __construct(
        public readonly ProductId $id,
        public readonly string $categoryId,
        public readonly SKU $sku,
        public readonly string $name,
        public readonly Barcode $barcode,
        public readonly string $unitOfMeasure,
        public readonly bool $isPerishable,
        public readonly StockLimits $stockLimits,
        public readonly ?string $imagePath,
        private bool $active,
    ) {
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function deactivate(): void
    {
        if (! $this->active) {
            throw new ProductAlreadyInactiveException();
        }

        $this->active = false;
    }
}
