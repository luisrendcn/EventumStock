<?php

declare(strict_types=1);


namespace Inventory\Shared\Application\Contracts;

interface PasswordHasherInterface
{
    public function check(string $plain, string $hash): bool;

    public function make(string $plain): string;
}
