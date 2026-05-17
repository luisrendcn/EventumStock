<?php

declare(strict_types=1);


namespace Inventory\Shared\Infrastructure\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

final class GenerateLowStockNotificationsJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function handle(): void
    {
        $items = DB::table('inventory')
            ->join('products', 'products.id', '=', 'inventory.product_id')
            ->where('products.is_active', true)
            ->whereColumn('inventory.qty_available', '<=', 'products.stock_min')
            ->select('inventory.product_id', 'inventory.location_id', 'inventory.qty_available', 'products.stock_min', 'products.name')
            ->get();

        foreach ($items as $item) {
            $type = $item->qty_available <= 0 ? 'STOCKOUT' : 'LOW_STOCK';

            $exists = DB::table('notifications')
                ->where('product_id', $item->product_id)
                ->where('location_id', $item->location_id)
                ->where('type', $type)
                ->where('is_read', false)
                ->exists();

            if (! $exists) {
                DB::table('notifications')->insert([
                    'id' => (string) str()->uuid(),
                    'product_id' => $item->product_id,
                    'location_id' => $item->location_id,
                    'type' => $type,
                    'message' => "{$item->name} tiene {$item->qty_available} unidades disponibles. Minimo: {$item->stock_min}.",
                    'is_read' => false,
                    'created_at' => now(),
                ]);
            }
        }
    }
}
