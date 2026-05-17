<?php

declare(strict_types=1);


namespace Inventory\Inventory\Infrastructure\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inventory\Inventory\Application\DTOs\RegisterMovementRequest;
use Inventory\Inventory\Application\DTOs\TransferRequest;
use Inventory\Inventory\Application\UseCases\AdjustStock;
use Inventory\Inventory\Application\UseCases\GetMovementHistory;
use Inventory\Inventory\Application\UseCases\GetStockByLocation;
use Inventory\Inventory\Application\UseCases\RegisterEntry;
use Inventory\Inventory\Application\UseCases\RegisterExit;
use Inventory\Inventory\Application\UseCases\TransferStock;
use Inventory\Inventory\Infrastructure\Http\Requests\RegisterMovementHttpRequest;
use Inventory\Inventory\Infrastructure\Http\Requests\TransferHttpRequest;

final class InventoryController
{
    public function index(Request $request, GetStockByLocation $useCase): JsonResponse
    {
        return response()->json($useCase->execute($request->query('location_id'), (int) $request->integer('per_page', 15)));
    }

    public function byLocation(string $locationId, Request $request, GetStockByLocation $useCase): JsonResponse
    {
        return response()->json($useCase->execute($locationId, (int) $request->integer('per_page', 15)));
    }

    public function entry(RegisterMovementHttpRequest $request, RegisterEntry $useCase): JsonResponse
    {
        $data = $request->validated();
        $useCase->execute(new RegisterMovementRequest($data['product_id'], $data['location_id'], $request->user()->id, (int) $data['quantity'], $data['batch_id'] ?? null, $data['reason'] ?? null));

        return response()->json(['message' => 'Entrada registrada.'], 201);
    }

    public function exit(RegisterMovementHttpRequest $request, RegisterExit $useCase): JsonResponse
    {
        $data = $request->validated();
        $useCase->execute(new RegisterMovementRequest($data['product_id'], $data['location_id'], $request->user()->id, (int) $data['quantity'], $data['batch_id'] ?? null, $data['reason'] ?? null));

        return response()->json(['message' => 'Salida registrada.']);
    }

    public function adjust(RegisterMovementHttpRequest $request, AdjustStock $useCase): JsonResponse
    {
        $data = $request->validated();
        $useCase->execute(new RegisterMovementRequest($data['product_id'], $data['location_id'], $request->user()->id, (int) $data['quantity'], null, $data['reason'] ?? null));

        return response()->json(['message' => 'Ajuste registrado.']);
    }

    public function transfer(TransferHttpRequest $request, TransferStock $useCase): JsonResponse
    {
        $data = $request->validated();
        $ref = $useCase->execute(new TransferRequest($data['product_id'], $data['from_location_id'], $data['to_location_id'], $request->user()->id, (int) $data['quantity'], $data['reason'] ?? null));

        return response()->json(['message' => 'Transferencia registrada.', 'transfer_ref' => $ref], 201);
    }

    public function movements(Request $request, GetMovementHistory $useCase): JsonResponse
    {
        return response()->json($useCase->execute($request->only(['product_id', 'location_id', 'user_id', 'type', 'date_from', 'date_to']), (int) $request->integer('per_page', 15)));
    }
}
