<?php

declare(strict_types=1);


namespace Inventory\Auth\Application\DTOs;

final readonly class LoginRequest
{
    public function __construct(
        public string $email,
        public string $password,
    ) {
    }
}
