<?php

declare(strict_types=1);


namespace Inventory\Auth\Infrastructure\Security;

use Illuminate\Support\Facades\Hash;
use Inventory\Shared\Application\Contracts\PasswordHasherInterface;

final class LaravelPasswordHasher implements PasswordHasherInterface
{
    public function check(string $plain, string $hash): bool
    {
        return Hash::check($plain, $hash);
    }

    public function make(string $plain): string
    {
        return Hash::make($plain);
    }
}
