<?php

declare(strict_types=1);


namespace Inventory\Predictions\Infrastructure\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Inventory\Predictions\Application\UseCases\CalculatePredictions;

final class RecalculatePredictionsJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function handle(CalculatePredictions $useCase): void
    {
        $items = DB::table('inventory')
            ->select('product_id', 'location_id')
            ->orderBy('product_id')
            ->get()
            ->map(fn ($row) => ['product_id' => $row->product_id, 'location_id' => $row->location_id])
            ->all();

        $useCase->execute($items);
    }
}
