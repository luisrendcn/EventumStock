<?php

declare(strict_types=1);


namespace Inventory\Auth\Infrastructure\Persistence\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Tymon\JWTAuth\Contracts\JWTSubject;

final class UserModel extends Authenticatable implements JWTSubject
{
    use Notifiable;

    protected $table = 'users';
    protected $keyType = 'string';
    public $incrementing = false;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $fillable = ['id', 'location_id', 'name', 'email', 'password_hash', 'role', 'is_active', 'last_login', 'failed_logins'];
    protected $hidden = ['password_hash'];
    protected $casts = ['is_active' => 'bool', 'last_login' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(function (self $model): void {
            $model->id ??= (string) Str::uuid();
        });
    }

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return ['role' => $this->role, 'location_id' => $this->location_id];
    }
}
