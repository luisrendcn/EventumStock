<?php

declare(strict_types=1);


namespace Inventory\Auth\Application\UseCases;

use Inventory\Auth\Application\DTOs\AuthResponse;
use Inventory\Shared\Application\Contracts\TokenServiceInterface;

final class RefreshToken
{
    public function __construct(private readonly TokenServiceInterface $tokens)
    {
    }

    public function execute(): AuthResponse
    {
        return new AuthResponse($this->tokens->refresh(), []);
    }
}
