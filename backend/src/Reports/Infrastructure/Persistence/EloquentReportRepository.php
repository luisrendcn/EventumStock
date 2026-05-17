<?php

declare(strict_types=1);


namespace Inventory\Reports\Infrastructure\Persistence;

use Illuminate\Support\Facades\DB;
use Inventory\Reports\Domain\Repositories\ReportRepositoryInterface;

final class EloquentReportRepository implements ReportRepositoryInterface
{
    public function movements(array $filters): array
    {
        return DB::table('stock_movements')->when($filters['location_id'] ?? null, fn ($q, $v) => $q->where('location_id', $v))->orderByDesc('created_at')->limit(500)->get()->toArray();
    }

    public function stockout(array $filters): array
    {
        return DB::table('inventory')->where('qty_available', 0)->get()->toArray();
    }

    public function expiring(array $filters): array
    {
        return DB::table('batches')->whereDate('expiration_date', '<=', now()->addDays((int) ($filters['days'] ?? 15)))->orderBy('expiration_date')->get()->toArray();
    }
}
