<?php

declare(strict_types=1);


namespace Inventory\Products\Application\DTOs;

final readonly class UpdateProductRequest
{
    public function __construct(
        public string $id,
        public string $categoryId,
        public string $sku,
        public string $name,
        public ?string $barcode,
        public string $unitOfMeasure,
        public bool $isPerishable,
        public int $stockMin,
        public int $stockMax,
        public ?string $imagePath = null,
    ) {
    }
}
