<?php

declare(strict_types=1);


namespace Inventory\Products\Application\UseCases;

use Inventory\Products\Application\DTOs\CreateProductRequest;
use Inventory\Products\Domain\Entities\Product;
use Inventory\Products\Domain\Exceptions\DuplicateBarcodeException;
use Inventory\Products\Domain\Repositories\ProductRepositoryInterface;
use Inventory\Products\Domain\ValueObjects\Barcode;
use Inventory\Products\Domain\ValueObjects\ProductId;
use Inventory\Products\Domain\ValueObjects\SKU;
use Inventory\Products\Domain\ValueObjects\StockLimits;

final class CreateProduct
{
    public function __construct(private readonly ProductRepositoryInterface $products)
    {
    }

    public function execute(CreateProductRequest $request): Product
    {
        if ($request->barcode && $this->products->existsByBarcode($request->barcode)) {
            throw new DuplicateBarcodeException();
        }

        return $this->products->save(new Product(
            new ProductId(self::uuid()),
            $request->categoryId,
            new SKU($request->sku),
            $request->name,
            new Barcode($request->barcode),
            $request->unitOfMeasure,
            $request->isPerishable,
            new StockLimits($request->stockMin, $request->stockMax),
            $request->imagePath,
            true,
        ));
    }

    private static function uuid(): string
    {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));
    }
}
