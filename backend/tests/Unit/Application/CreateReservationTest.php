<?php

declare(strict_types=1);


namespace Tests\Unit\Application;

use Inventory\Inventory\Domain\Entities\InventoryEntry;
use Inventory\Inventory\Domain\Repositories\InventoryRepositoryInterface;
use Inventory\Reservations\Application\DTOs\ReservationRequest;
use Inventory\Reservations\Application\UseCases\CreateReservation;
use Inventory\Reservations\Domain\Entities\Reservation;
use Inventory\Reservations\Domain\Exceptions\ReservationStockException;
use Inventory\Reservations\Domain\Repositories\ReservationRepositoryInterface;
use Inventory\Shared\Application\TransactionManagerInterface;
use PHPUnit\Framework\TestCase;

final class CreateReservationTest extends TestCase
{
    public function test_it_rejects_reservation_without_available_stock(): void
    {
        $this->expectException(ReservationStockException::class);

        $reservations = new class implements ReservationRepositoryInterface {
            public function create(Reservation $reservation): Reservation { return $reservation; }
            public function expiredActive(): array { return []; }
            public function markExpired(string $reservationId): void {}
            public function markConsumed(string $reservationId): void {}
            public function findActive(string $reservationId): ?Reservation { return null; }
        };
        $inventory = new class implements InventoryRepositoryInterface {
            public function getByProductLocation(string $productId, string $locationId): ?InventoryEntry { return new InventoryEntry($productId, $locationId, 0, 0); }
            public function upsertAvailable(string $productId, string $locationId, int $available): void {}
            public function incrementAvailable(string $productId, string $locationId, int $quantity): void {}
            public function decrementAvailable(string $productId, string $locationId, int $quantity): void {}
            public function incrementReserved(string $productId, string $locationId, int $quantity): void {}
            public function decrementReserved(string $productId, string $locationId, int $quantity): void {}
            public function listByLocation(?string $locationId, int $perPage = 15): array { return []; }
        };
        $tx = new class implements TransactionManagerInterface { public function transactional(callable $operation): mixed { return $operation(); } };

        (new CreateReservation($reservations, $inventory, $tx))->execute(new ReservationRequest('p', 'l', 'u', 1));
    }
}
