<?php

declare(strict_types=1);


namespace Inventory\Shared\Infrastructure\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class LocationScopeMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $locationId = $request->route('locationId')
            ?? $request->input('location_id')
            ?? $request->input('from_location_id');

        if ($user && $user->role !== 'ADMIN_GLOBAL' && $locationId && $user->location_id !== $locationId) {
            return response()->json(['message' => 'No puede modificar inventario de otra sede.'], 403);
        }

        return $next($request);
    }
}
