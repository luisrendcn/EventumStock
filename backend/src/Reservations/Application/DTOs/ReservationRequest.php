<?php

declare(strict_types=1);


namespace Inventory\Reservations\Application\DTOs;

final readonly class ReservationRequest
{
    public function __construct(
        public string $productId,
        public string $locationId,
        public string $userId,
        public int $quantity,
        public int $ttlMinutes = 15,
    ) {
    }
}
