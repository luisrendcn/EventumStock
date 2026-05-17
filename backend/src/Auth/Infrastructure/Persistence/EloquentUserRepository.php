<?php

declare(strict_types=1);


namespace Inventory\Auth\Infrastructure\Persistence;

use Inventory\Auth\Domain\Entities\User;
use Inventory\Auth\Domain\Repositories\UserRepositoryInterface;
use Inventory\Auth\Domain\ValueObjects\Email;
use Inventory\Auth\Domain\ValueObjects\Role;
use Inventory\Auth\Domain\ValueObjects\UserId;
use Inventory\Auth\Infrastructure\Persistence\Models\UserModel;

final class EloquentUserRepository implements UserRepositoryInterface
{
    public function findActiveByEmail(string $email): ?User
    {
        $model = UserModel::query()->where('email', $email)->where('is_active', true)->first();

        return $model ? $this->toDomain($model) : null;
    }

    public function touchLastLogin(string $userId): void
    {
        UserModel::query()->whereKey($userId)->update(['last_login' => now(), 'failed_logins' => 0]);
    }

    public function incrementFailedLogin(string $email): void
    {
        UserModel::query()->where('email', $email)->increment('failed_logins');
    }

    private function toDomain(UserModel $model): User
    {
        return new User(
            new UserId($model->id),
            $model->location_id,
            $model->name,
            new Email($model->email),
            $model->password_hash,
            new Role($model->role),
            (bool) $model->is_active,
        );
    }
}
