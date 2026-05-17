<?php

declare(strict_types=1);


namespace Inventory\Auth\Domain\Entities;

use Inventory\Auth\Domain\ValueObjects\Email;
use Inventory\Auth\Domain\ValueObjects\Role;
use Inventory\Auth\Domain\ValueObjects\UserId;

final class User
{
    public function __construct(
        public readonly UserId $id,
        public readonly string $locationId,
        public readonly string $name,
        public readonly Email $email,
        public readonly string $passwordHash,
        public readonly Role $role,
        public readonly bool $isActive,
    ) {
    }
}
