<?php

declare(strict_types=1);


namespace Inventory\Inventory\Infrastructure\Persistence\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

final class InventoryModel extends Model
{
    protected $table = 'inventory';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['id', 'product_id', 'location_id', 'qty_available', 'qty_reserved', 'updated_at'];

    protected static function booted(): void
    {
        static::creating(fn (self $model) => $model->id ??= (string) Str::uuid());
    }
}
