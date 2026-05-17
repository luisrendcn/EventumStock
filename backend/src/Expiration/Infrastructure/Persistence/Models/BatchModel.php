<?php

declare(strict_types=1);


namespace Inventory\Expiration\Infrastructure\Persistence\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

final class BatchModel extends Model
{
    protected $table = 'batches';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['id', 'product_id', 'location_id', 'quantity', 'expiration_date', 'entry_date', 'discount_pct', 'created_at'];
    protected $casts = ['expiration_date' => 'date', 'entry_date' => 'date', 'discount_pct' => 'float'];

    protected static function booted(): void
    {
        static::creating(fn (self $model) => $model->id ??= (string) Str::uuid());
    }
}
