<?php

declare(strict_types=1);


namespace Inventory\Auth\Application\UseCases;

use Inventory\Auth\Application\DTOs\AuthResponse;
use Inventory\Auth\Application\DTOs\LoginRequest;
use Inventory\Auth\Domain\Repositories\UserRepositoryInterface;
use Inventory\Shared\Application\Contracts\PasswordHasherInterface;
use Inventory\Shared\Application\Contracts\TokenServiceInterface;
use Inventory\Shared\Domain\Exceptions\DomainException;

final class LoginUser
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
        private readonly PasswordHasherInterface $passwords,
        private readonly TokenServiceInterface $tokens,
    ) {
    }

    public function execute(LoginRequest $request): AuthResponse
    {
        $user = $this->users->findActiveByEmail($request->email);

        if (! $user || ! $this->passwords->check($request->password, $user->passwordHash)) {
            $this->users->incrementFailedLogin($request->email);
            throw new class('Credenciales invalidas.') extends DomainException {
            };
        }

        $this->users->touchLastLogin((string) $user->id);

        return new AuthResponse($this->tokens->issue($user), [
            'id' => (string) $user->id,
            'name' => $user->name,
            'email' => $user->email->value,
            'role' => $user->role->value,
            'location_id' => $user->locationId,
        ]);
    }
}
