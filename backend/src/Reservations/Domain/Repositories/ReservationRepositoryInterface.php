<?php

declare(strict_types=1);


namespace Inventory\Reservations\Domain\Repositories;

use Inventory\Reservations\Domain\Entities\Reservation;

interface ReservationRepositoryInterface
{
    public function create(Reservation $reservation): Reservation;

    /** @return Reservation[] */
    public function expiredActive(): array;

    public function markExpired(string $reservationId): void;

    public function markConsumed(string $reservationId): void;

    public function findActive(string $reservationId): ?Reservation;
}
