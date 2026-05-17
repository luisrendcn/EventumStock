<?php

declare(strict_types=1);


namespace Inventory\Reservations\Domain\Entities;

use DateTimeImmutable;
use Inventory\Reservations\Domain\ValueObjects\ReservationStatus;

final readonly class Reservation
{
    public function __construct(
        public string $id,
        public string $productId,
        public string $locationId,
        public string $userId,
        public int $quantity,
        public DateTimeImmutable $expiresAt,
        public ReservationStatus $status,
    ) {
    }
}
