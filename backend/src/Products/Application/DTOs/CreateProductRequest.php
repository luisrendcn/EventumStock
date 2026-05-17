<?php

declare(strict_types=1);


namespace Inventory\Products\Application\DTOs;

final readonly class CreateProductRequest
{
    public function __construct(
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
