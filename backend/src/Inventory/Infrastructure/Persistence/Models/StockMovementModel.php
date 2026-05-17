<?php

declare(strict_types=1);


namespace Inventory\Inventory\Infrastructure\Persistence\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

final class StockMovementModel extends Model
{
    protected $table = 'stock_movements';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['id', 'product_id', 'location_id', 'user_id', 'batch_id', 'type', 'quantity', 'reason', 'transfer_ref', 'created_at'];

    protected static function booted(): void
    {
        static::creating(fn (self $model) => $model->id ??= (string) Str::uuid());
    }
}
