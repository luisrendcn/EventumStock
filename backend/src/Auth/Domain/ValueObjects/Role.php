<?php

declare(strict_types=1);


namespace Inventory\Auth\Domain\ValueObjects;

use InvalidArgumentException;

final readonly class Role
{
    public const ADMIN_GLOBAL = 'ADMIN_GLOBAL';
    public const ADMIN_SEDE = 'ADMIN_SEDE';
    public const OPERADOR = 'OPERADOR';

    private const VALUES = [self::ADMIN_GLOBAL, self::ADMIN_SEDE, self::OPERADOR];

    public function __construct(public string $value)
    {
        if (! in_array($value, self::VALUES, true)) {
            throw new InvalidArgumentException('Invalid user role.');
        }
    }
}
