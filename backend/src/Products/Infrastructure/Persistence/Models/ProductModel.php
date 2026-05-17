<?php

declare(strict_types=1);


namespace Inventory\Products\Infrastructure\Persistence\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

final class ProductModel extends Model
{
    protected $table = 'products';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = ['id', 'category_id', 'sku', 'name', 'barcode', 'unit_of_measure', 'is_perishable', 'stock_min', 'stock_max', 'image_path', 'is_active'];
    protected $casts = ['is_perishable' => 'bool', 'is_active' => 'bool'];

    protected static function booted(): void
    {
        static::creating(fn (self $model) => $model->id ??= (string) Str::uuid());
    }
}
