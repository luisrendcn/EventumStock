<?php

declare(strict_types=1);


namespace Inventory\Auth\Application\DTOs;

final readonly class AuthResponse
{
    public function __construct(
        public string $token,
        public array $user,
    ) {
    }

    public function toArray(): array
    {
        return ['token' => $this->token, 'user' => $this->user];
    }
}
