<?php

declare(strict_types=1);


namespace Inventory\Shared\Infrastructure\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;

final class JwtAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        JWTAuth::parseToken()->authenticate();

        return $next($request);
    }
}
