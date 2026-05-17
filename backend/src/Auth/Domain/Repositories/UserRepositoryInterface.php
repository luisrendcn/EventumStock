<?php

declare(strict_types=1);


namespace Inventory\Auth\Domain\Repositories;

use Inventory\Auth\Domain\Entities\User;

interface UserRepositoryInterface
{
    public function findActiveByEmail(string $email): ?User;

    public function touchLastLogin(string $userId): void;

    public function incrementFailedLogin(string $email): void;
}
