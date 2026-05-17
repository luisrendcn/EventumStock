<?php

declare(strict_types=1);


namespace Inventory\Products\Application\UseCases;

use Inventory\Products\Application\DTOs\UpdateProductRequest;
use Inventory\Products\Domain\Entities\Product;
use Inventory\Products\Domain\Exceptions\DuplicateBarcodeException;
use Inventory\Products\Domain\Repositories\ProductRepositoryInterface;
use Inventory\Products\Domain\ValueObjects\Barcode;
use Inventory\Products\Domain\ValueObjects\ProductId;
use Inventory\Products\Domain\ValueObjects\SKU;
use Inventory\Products\Domain\ValueObjects\StockLimits;
use Inventory\Shared\Domain\Exceptions\DomainException;

final class UpdateProduct
{
    public function __construct(private readonly ProductRepositoryInterface $products)
    {
    }

    public function execute(UpdateProductRequest $request): Product
    {
        $current = $this->products->findById($request->id) ?? throw new class('Producto no encontrado.') extends DomainException {
        };

        if ($request->barcode && $this->products->existsByBarcode($request->barcode, $request->id)) {
            throw new DuplicateBarcodeException();
        }

        return $this->products->update(new Product(
            new ProductId($request->id),
            $request->categoryId,
            new SKU($request->sku),
            $request->name,
            new Barcode($request->barcode),
            $request->unitOfMeasure,
            $request->isPerishable,
            new StockLimits($request->stockMin, $request->stockMax),
            $request->imagePath,
            $current->isActive(),
        ));
    }
}
