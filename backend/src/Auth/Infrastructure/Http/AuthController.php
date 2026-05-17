<?php

declare(strict_types=1);


namespace Inventory\Auth\Infrastructure\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inventory\Auth\Application\DTOs\LoginRequest;
use Inventory\Auth\Application\UseCases\LoginUser;
use Inventory\Auth\Application\UseCases\LogoutUser;
use Inventory\Auth\Application\UseCases\RefreshToken;

final class AuthController
{
    public function login(Request $request, LoginUser $useCase): JsonResponse
    {
        $validated = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);

        return response()->json($useCase->execute(new LoginRequest($validated['email'], $validated['password']))->toArray());
    }

    public function logout(LogoutUser $useCase): JsonResponse
    {
        $useCase->execute();

        return response()->json(['message' => 'Sesion cerrada.']);
    }

    public function refresh(RefreshToken $useCase): JsonResponse
    {
        return response()->json($useCase->execute()->toArray());
    }
}
