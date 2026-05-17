<?php

declare(strict_types=1);


namespace Inventory\Predictions\Infrastructure\Http;

use Illuminate\Http\JsonResponse;
use Inventory\Predictions\Application\UseCases\GetPredictionsByLocation;

final class PredictionController
{
    public function index(GetPredictionsByLocation $useCase): JsonResponse
    {
        return response()->json($useCase->execute(null));
    }

    public function byLocation(string $locationId, GetPredictionsByLocation $useCase): JsonResponse
    {
        return response()->json($useCase->execute($locationId));
    }
}
