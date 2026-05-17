<?php

declare(strict_types=1);


namespace Inventory\Inventory\Domain\ValueObjects;

use InvalidArgumentException;

final readonly class MovementType
{
    public const IN = 'IN';
    public const OUT = 'OUT';
    public const ADJUST_IN = 'ADJUST_IN';
    public const ADJUST_OUT = 'ADJUST_OUT';
    public const TRANSFER_IN = 'TRANSFER_IN';
    public const TRANSFER_OUT = 'TRANSFER_OUT';
    public const RESERVATION_IN = 'RESERVATION_IN';
    public const RESERVATION_OUT = 'RESERVATION_OUT';

    private const VALUES = [
        self::IN,
        self::OUT,
        self::ADJUST_IN,
        self::ADJUST_OUT,
        self::TRANSFER_IN,
        self::TRANSFER_OUT,
        self::RESERVATION_IN,
        self::RESERVATION_OUT,
    ];

    public function __construct(public string $value)
    {
        if (! in_array($value, self::VALUES, true)) {
            throw new InvalidArgumentException('Invalid movement type.');
        }
    }
}
