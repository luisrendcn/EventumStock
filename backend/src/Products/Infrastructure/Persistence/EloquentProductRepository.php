<?php

declare(strict_types=1);


namespace Inventory\Products\Infrastructure\Persistence;

use Inventory\Products\Domain\Entities\Product;
use Inventory\Products\Domain\Repositories\ProductRepositoryInterface;
use Inventory\Products\Domain\ValueObjects\Barcode;
use Inventory\Products\Domain\ValueObjects\ProductId;
use Inventory\Products\Domain\ValueObjects\SKU;
use Inventory\Products\Domain\ValueObjects\StockLimits;
use Inventory\Products\Infrastructure\Persistence\Models\ProductModel;

final class EloquentProductRepository implements ProductRepositoryInterface
{
    public function save(Product $product): Product
    {
        ProductModel::query()->create($this->toPersistence($product));

        return $product;
    }

    public function update(Product $product): Product
    {
        ProductModel::query()->whereKey((string) $product->id)->update($this->toPersistence($product));

        return $product;
    }

    public function findById(string $id): ?Product
    {
        $model = ProductModel::query()->find($id);

        return $model ? $this->toDomain($model) : null;
    }

    public function findByBarcode(string $barcode): ?Product
    {
        $model = ProductModel::query()->where('barcode', $barcode)->first();

        return $model ? $this->toDomain($model) : null;
    }

    public function existsByBarcode(string $barcode, ?string $exceptId = null): bool
    {
        return ProductModel::query()
            ->where('barcode', $barcode)
            ->when($exceptId, fn ($query) => $query->where('id', '!=', $exceptId))
            ->exists();
    }

    public function deactivate(string $id): void
    {
        ProductModel::query()->whereKey($id)->update(['is_active' => false]);
    }

    public function paginate(array $filters, int $perPage = 15): array
    {
        return ProductModel::query()
            ->when($filters['name'] ?? null, fn ($query, $name) => $query->where('name', 'ilike', "%{$name}%"))
            ->when($filters['category_id'] ?? null, fn ($query, $category) => $query->where('category_id', $category))
            ->when($filters['barcode'] ?? null, fn ($query, $barcode) => $query->where('barcode', $barcode))
            ->orderBy('name')
            ->paginate($perPage)
            ->toArray();
    }

    private function toPersistence(Product $product): array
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

    private function toDomain(ProductModel $model): Product
    {
        return new Product(
            new ProductId($model->id),
            $model->category_id,
            new SKU($model->sku),
            $model->name,
            new Barcode($model->barcode),
            $model->unit_of_measure,
            (bool) $model->is_perishable,
            new StockLimits((int) $model->stock_min, (int) $model->stock_max),
            $model->image_path,
            (bool) $model->is_active,
        );
    }
}
