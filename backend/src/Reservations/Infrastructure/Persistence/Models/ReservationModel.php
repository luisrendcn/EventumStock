<?php

declare(strict_types=1);


namespace Inventory\Reservations\Infrastructure\Persistence\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

final class ReservationModel extends Model
{
    protected $table = 'reservations';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['id', 'product_id', 'location_id', 'user_id', 'quantity', 'expires_at', 'status', 'created_at'];
    protected $casts = ['expires_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(fn (self $model) => $model->id ??= (string) Str::uuid());
    }
}
