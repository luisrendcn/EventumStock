<?php

declare(strict_types=1);


namespace Inventory\Expiration\Infrastructure\Http;

use DateTimeImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inventory\Expiration\Application\DTOs\BatchRequest;
use Inventory\Expiration\Application\UseCases\GetExpiredBatches;
use Inventory\Expiration\Application\UseCases\GetExpiringBatches;
use Inventory\Expiration\Application\UseCases\RegisterBatch;

final class ExpirationController
{
    public function batches(GetExpiringBatches $useCase): JsonResponse
    {
        return response()->json($useCase->execute(365));
    }

    public function store(Request $request, RegisterBatch $useCase): JsonResponse
    {
        $data = $request->validate(['product_id' => ['required', 'uuid'], 'location_id' => ['required', 'uuid'], 'quantity' => ['required', 'integer', 'min:0'], 'expiration_date' => ['required', 'date']]);
        $batch = $useCase->execute(new BatchRequest($data['product_id'], $data['location_id'], (int) $data['quantity'], new DateTimeImmutable($data['expiration_date'])));

        return response()->json(['id' => $batch->id], 201);
    }

    public function expiring(Request $request, GetExpiringBatches $useCase): JsonResponse
    {
        return response()->json($useCase->execute((int) $request->integer('days', 15)));
    }

    public function expired(GetExpiredBatches $useCase): JsonResponse
    {
        return response()->json($useCase->execute());
    }
}
