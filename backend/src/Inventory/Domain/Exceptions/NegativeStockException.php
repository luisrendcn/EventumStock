<?php

declare(strict_types=1);


namespace Inventory\Inventory\Domain\Exceptions;

use Inventory\Shared\Domain\Exceptions\DomainException;

final class NegativeStockException extends DomainException
{
    public function __construct()
    {
        parent::__construct('El stock no puede ser negativo.');
    }
}
