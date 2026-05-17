<?php

declare(strict_types=1);


namespace Inventory\Reservations\Application\UseCases;

use Inventory\Inventory\Domain\Repositories\InventoryRepositoryInterface;
use Inventory\Reservations\Domain\Repositories\ReservationRepositoryInterface;
use Inventory\Shared\Application\Contracts\AuditLogRepositoryInterface;
use Inventory\Shared\Application\TransactionManagerInterface;

final class ReleaseExpiredReservations
{
    public function __construct(
        private readonly ReservationRepositoryInterface $reservations,
        private readonly InventoryRepositoryInterface $inventory,
        private readonly TransactionManagerInterface $transactions,
        private readonly AuditLogRepositoryInterface $audit,
    ) {
    }

    public function execute(): int
    {
        $released = 0;

        foreach ($this->reservations->expiredActive() as $reservation) {
            $this->transactions->transactional(function () use ($reservation, &$released): void {
                $this->inventory->incrementAvailable($reservation->productId, $reservation->locationId, $reservation->quantity);
                $this->inventory->decrementReserved($reservation->productId, $reservation->locationId, $reservation->quantity);
                $this->reservations->markExpired($reservation->id);
                $this->audit->record($reservation->userId, 'reservations', $reservation->id, 'UPDATE', ['status' => 'EXPIRED']);
                $released++;
            });
        }

        return $released;
    }
}
