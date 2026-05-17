<?php

declare(strict_types=1);


namespace Inventory\Reservations\Infrastructure\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inventory\Reservations\Application\DTOs\ReservationRequest;
use Inventory\Reservations\Application\UseCases\ConsumeReservation;
use Inventory\Reservations\Application\UseCases\CreateReservation;

final class ReservationController
{
    public function store(Request $request, CreateReservation $useCase): JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'uuid'],
            'location_id' => ['required', 'uuid'],
            'quantity' => ['required', 'integer', 'min:1'],
            'ttl_minutes' => ['nullable', 'integer', 'min:1'],
        ]);

        $reservation = $useCase->execute(new ReservationRequest($data['product_id'], $data['location_id'], $request->user()->id, (int) $data['quantity'], (int) ($data['ttl_minutes'] ?? config('inventory.reservation_ttl', 15))));

        return response()->json(['id' => $reservation->id, 'expires_at' => $reservation->expiresAt->format(DATE_ATOM)], 201);
    }

    public function destroy(string $id, ConsumeReservation $useCase): JsonResponse
    {
        $useCase->execute($id);

        return response()->json(status: 204);
    }
}
