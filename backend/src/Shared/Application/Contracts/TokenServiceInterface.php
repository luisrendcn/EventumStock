<?php

declare(strict_types=1);


namespace Inventory\Shared\Application\Contracts;

use Inventory\Auth\Domain\Entities\User;

interface TokenServiceInterface
{
    public function issue(User $user): string;

    public function refresh(): string;

    public function invalidate(): void;
}
