<?php

declare(strict_types=1);


namespace Inventory\Reports\Infrastructure\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inventory\Reports\Application\UseCases\GenerateExpiringReport;
use Inventory\Reports\Application\UseCases\GenerateMovementsReport;
use Inventory\Reports\Application\UseCases\GenerateStockoutReport;

final class ReportController
{
    public function movements(Request $request, GenerateMovementsReport $useCase): JsonResponse
    {
        return response()->json($useCase->execute($request->query()));
    }

    public function stockout(Request $request, GenerateStockoutReport $useCase): JsonResponse
    {
        return response()->json($useCase->execute($request->query()));
    }

    public function expiring(Request $request, GenerateExpiringReport $useCase): JsonResponse
    {
        return response()->json($useCase->execute($request->query()));
    }

    public function export(Request $request): JsonResponse
    {
        $data = $request->validate(['type' => ['required', 'string'], 'format' => ['required', 'in:pdf,excel'], 'filters' => ['array']]);

        return response()->json(['message' => 'Exportacion preparada.', 'type' => $data['type'], 'format' => $data['format']]);
    }
}
