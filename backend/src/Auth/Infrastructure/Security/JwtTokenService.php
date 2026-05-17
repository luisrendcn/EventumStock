<?php

declare(strict_types=1);


namespace Inventory\Auth\Infrastructure\Security;

use Inventory\Auth\Domain\Entities\User;
use Inventory\Auth\Infrastructure\Persistence\Models\UserModel;
use Inventory\Shared\Application\Contracts\TokenServiceInterface;
use Tymon\JWTAuth\Facades\JWTAuth;

final class JwtTokenService implements TokenServiceInterface
{
    public function issue(User $user): string
    {
        $model = UserModel::query()->findOrFail((string) $user->id);

        return JWTAuth::fromUser($model);
    }

    public function refresh(): string
    {
        return JWTAuth::parseToken()->refresh();
    }

    public function invalidate(): void
    {
        JWTAuth::parseToken()->invalidate();
    }
}
