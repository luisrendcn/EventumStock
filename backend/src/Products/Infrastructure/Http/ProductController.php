<?php

declare(strict_types=1);


namespace Inventory\Products\Infrastructure\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inventory\Products\Application\DTOs\CreateProductRequest;
use Inventory\Products\Application\DTOs\ProductResponse;
use Inventory\Products\Application\DTOs\UpdateProductRequest as UpdateProductDTO;
use Inventory\Products\Application\UseCases\CreateProduct;
use Inventory\Products\Application\UseCases\DeactivateProduct;
use Inventory\Products\Application\UseCases\GetProductByBarcode;
use Inventory\Products\Application\UseCases\ListProducts;
use Inventory\Products\Application\UseCases\UpdateProduct;
use Inventory\Products\Infrastructure\Http\Requests\StoreProductRequest;
use Inventory\Products\Infrastructure\Http\Requests\UpdateProductRequest;

final class ProductController
{
    public function index(Request $request, ListProducts $useCase): JsonResponse
    {
        return response()->json($useCase->execute($request->only(['name', 'category_id', 'barcode']), (int) $request->integer('per_page', 15)));
    }

    public function store(StoreProductRequest $request, CreateProduct $useCase): JsonResponse
    {
        $data = $request->validated();
        $product = $useCase->execute(new CreateProductRequest(
            $data['category_id'],
            $data['sku'],
            $data['name'],
            $data['barcode'] ?? null,
            $data['unit_of_measure'],
            (bool) ($data['is_perishable'] ?? false),
            (int) $data['stock_min'],
            (int) $data['stock_max'],
            $data['image_path'] ?? null,
        ));

        return response()->json(ProductResponse::fromDomain($product), 201);
    }

    public function show(string $id, \Inventory\Products\Domain\Repositories\ProductRepositoryInterface $products): JsonResponse
    {
        $product = $products->findById($id);

        return $product ? response()->json(ProductResponse::fromDomain($product)) : response()->json(['message' => 'Not found'], 404);
    }

    public function update(string $id, UpdateProductRequest $request, UpdateProduct $useCase): JsonResponse
    {
        $data = $request->validated();
        $product = $useCase->execute(new UpdateProductDTO(
            $id,
            $data['category_id'],
            $data['sku'],
            $data['name'],
            $data['barcode'] ?? null,
            $data['unit_of_measure'],
            (bool) ($data['is_perishable'] ?? false),
            (int) $data['stock_min'],
            (int) $data['stock_max'],
            $data['image_path'] ?? null,
        ));

        return response()->json(ProductResponse::fromDomain($product));
    }

    public function destroy(string $id, Request $request, DeactivateProduct $useCase): JsonResponse
    {
        $useCase->execute($id, $request->user()?->id);

        return response()->json(status: 204);
    }

    public function barcode(string $code, GetProductByBarcode $useCase): JsonResponse
    {
        $product = $useCase->execute($code);

        return $product ? response()->json(ProductResponse::fromDomain($product)) : response()->json(['message' => 'Not found'], 404);
    }
}
