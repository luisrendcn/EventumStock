<?php

declare(strict_types=1);


namespace Inventory\Products\Application\DTOs;

use Inventory\Products\Domain\Entities\Product;

final readonly class ProductResponse
{
    public static function fromDomain(Product $product): array
    {
        return [
            'id' => (string) $product->id,
            'category_id' => $product->categoryId,
            'sku' => $product->sku->value,
            'name' => $product->name,
            'barcode' => $product->barcode->value,
            'unit_of_measure' => $product->unitOfMeasure,
            'is_perishable' => $product->isPerishable,
            'stock_min' => $product->stockLimits->min,
            'stock_max' => $product->stockLimits->max,
            'image_path' => $product->imagePath,
            'is_active' => $product->isActive(),
        ];
    }
}
