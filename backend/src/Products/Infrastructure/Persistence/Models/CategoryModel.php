<?php

declare(strict_types=1);


namespace Inventory\Products\Infrastructure\Persistence\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

final class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['id', 'name', 'description', 'is_active', 'created_at'];
    protected $casts = ['is_active' => 'bool'];

    protected static function booted(): void
    {
        static::creating(fn (self $model) => $model->id ??= (string) Str::uuid());
    }
}
