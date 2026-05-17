<?php

declare(strict_types=1);


namespace Inventory\Auth\Application\UseCases;

use Inventory\Shared\Application\Contracts\TokenServiceInterface;

final class LogoutUser
{
    public function __construct(private readonly TokenServiceInterface $tokens)
    {
    }

    public function execute(): void
    {
        $this->tokens->invalidate();
    }
}
