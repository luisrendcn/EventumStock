<?php

declare(strict_types=1);


namespace Inventory\Reservations\Infrastructure\Persistence;

use DateTimeImmutable;
use Inventory\Reservations\Domain\Entities\Reservation;
use Inventory\Reservations\Domain\Repositories\ReservationRepositoryInterface;
use Inventory\Reservations\Domain\ValueObjects\ReservationStatus;
use Inventory\Reservations\Infrastructure\Persistence\Models\ReservationModel;

final class EloquentReservationRepository implements ReservationRepositoryInterface
{
    public function create(Reservation $reservation): Reservation
    {
        ReservationModel::query()->create([
            'id' => $reservation->id,
            'product_id' => $reservation->productId,
            'location_id' => $reservation->locationId,
            'user_id' => $reservation->userId,
            'quantity' => $reservation->quantity,
            'expires_at' => $reservation->expiresAt,
            'status' => $reservation->status->value,
            'created_at' => now(),
        ]);

        return $reservation;
    }

    public function expiredActive(): array
    {
        return ReservationModel::query()
            ->where('status', ReservationStatus::ACTIVE)
            ->where('expires_at', '<', now())
            ->get()
            ->map(fn (ReservationModel $model) => $this->toDomain($model))
            ->all();
    }

    public function markExpired(string $reservationId): void
    {
        ReservationModel::query()->whereKey($reservationId)->update(['status' => ReservationStatus::EXPIRED]);
    }

    public function markConsumed(string $reservationId): void
    {
        ReservationModel::query()->whereKey($reservationId)->update(['status' => ReservationStatus::CONSUMED]);
    }

    public function findActive(string $reservationId): ?Reservation
    {
        $model = ReservationModel::query()->whereKey($reservationId)->where('status', ReservationStatus::ACTIVE)->first();

        return $model ? $this->toDomain($model) : null;
    }

    private function toDomain(ReservationModel $model): Reservation
    {
        return new Reservation(
            $model->id,
            $model->product_id,
            $model->location_id,
            $model->user_id,
            (int) $model->quantity,
            new DateTimeImmutable($model->expires_at->toDateTimeString()),
            new ReservationStatus($model->status),
        );
    }
}
