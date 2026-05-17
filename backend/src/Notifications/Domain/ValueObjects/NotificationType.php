<?php

declare(strict_types=1);


namespace Inventory\Notifications\Domain\ValueObjects;

use InvalidArgumentException;

final readonly class NotificationType
{
    public const LOW_STOCK = 'LOW_STOCK';
    public const STOCKOUT = 'STOCKOUT';
    public const EXPIRING = 'EXPIRING';
    public const EXPIRED = 'EXPIRED';
    public const RISK = 'RISK';

    public function __construct(public string $value)
    {
        if (! in_array($value, [self::LOW_STOCK, self::STOCKOUT, self::EXPIRING, self::EXPIRED, self::RISK], true)) {
            throw new InvalidArgumentException('Invalid notification type.');
        }
    }
}
