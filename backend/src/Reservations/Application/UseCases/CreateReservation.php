<?php

declare(strict_types=1);


namespace Inventory\Reservations\Application\UseCases;

use DateTimeImmutable;
use Inventory\Inventory\Domain\Repositories\InventoryRepositoryInterface;
use Inventory\Inventory\Domain\Services\StockCalculator;
use Inventory\Reservations\Application\DTOs\ReservationRequest;
use Inventory\Reservations\Domain\Entities\Reservation;
use Inventory\Reservations\Domain\Exceptions\ReservationStockException;
use Inventory\Reservations\Domain\Repositories\ReservationRepositoryInterface;
use Inventory\Reservations\Domain\ValueObjects\ReservationStatus;
use Inventory\Shared\Application\TransactionManagerInterface;

final class CreateReservation
{
    public function __construct(
        private readonly ReservationRepositoryInterface $reservations,
        private readonly InventoryRepositoryInterface $inventory,
        private readonly TransactionManagerInterface $transactions,
        private readonly StockCalculator $calculator = new StockCalculator(),
    ) {
    }

    public function execute(ReservationRequest $request): Reservation
    {
        $entry = $this->inventory->getByProductLocation($request->productId, $request->locationId);

        try {
            $this->calculator->assertCanDecrease($entry?->available() ?? 0, $request->quantity);
        } catch (\Throwable) {
            throw new ReservationStockException();
        }

        return $this->transactions->transactional(function () use ($request): Reservation {
            $reservation = new Reservation(
                self::uuid(),
                $request->productId,
                $request->locationId,
                $request->userId,
                $request->quantity,
                (new DateTimeImmutable())->modify("+{$request->ttlMinutes} minutes"),
                new ReservationStatus(ReservationStatus::ACTIVE),
            );

            $created = $this->reservations->create($reservation);
            $this->inventory->decrementAvailable($request->productId, $request->locationId, $request->quantity);
            $this->inventory->incrementReserved($request->productId, $request->locationId, $request->quantity);

            return $created;
        });
    }

    private static function uuid(): string
    {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));
    }
}
