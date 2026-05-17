<?php

declare(strict_types=1);


namespace Inventory\Reservations\Domain\ValueObjects;

use InvalidArgumentException;

final readonly class ReservationStatus
{
    public const ACTIVE = 'ACTIVE';
    public const EXPIRED = 'EXPIRED';
    public const CONSUMED = 'CONSUMED';

    public function __construct(public string $value)
    {
        if (! in_array($value, [self::ACTIVE, self::EXPIRED, self::CONSUMED], true)) {
            throw new InvalidArgumentException('Invalid reservation status.');
        }
    }
}
