<?php

declare(strict_types=1);


namespace Tests\Unit\Domain;

use DateTimeImmutable;
use Inventory\Reservations\Domain\Entities\Reservation;
use Inventory\Reservations\Domain\ValueObjects\ReservationStatus;
use PHPUnit\Framework\TestCase;

final class ReservationTest extends TestCase
{
    public function test_reservation_keeps_active_status(): void
    {
        $reservation = new Reservation('00000000-0000-4000-8000-000000000001', 'p', 'l', 'u', 2, new DateTimeImmutable('+15 minutes'), new ReservationStatus(ReservationStatus::ACTIVE));

        self::assertSame('ACTIVE', $reservation->status->value);
    }
}
