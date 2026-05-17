<?php

declare(strict_types=1);


namespace Inventory\Reservations\Application\UseCases;

use Inventory\Inventory\Domain\Repositories\InventoryRepositoryInterface;
use Inventory\Reservations\Domain\Repositories\ReservationRepositoryInterface;
use Inventory\Shared\Application\TransactionManagerInterface;
use Inventory\Shared\Domain\Exceptions\DomainException;

final class ConsumeReservation
{
    public function __construct(
        private readonly ReservationRepositoryInterface $reservations,
        private readonly InventoryRepositoryInterface $inventory,
        private readonly TransactionManagerInterface $transactions,
    ) {
    }

    public function execute(string $reservationId): void
    {
        $reservation = $this->reservations->findActive($reservationId) ?? throw new class('Reserva activa no encontrada.') extends DomainException {
        };

        $this->transactions->transactional(function () use ($reservation): void {
            $this->inventory->decrementReserved($reservation->productId, $reservation->locationId, $reservation->quantity);
            $this->reservations->markConsumed($reservation->id);
        });
    }
}
