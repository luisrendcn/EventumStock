<?php

declare(strict_types=1);


namespace Inventory\Inventory\Domain\Exceptions;

use Inventory\Shared\Domain\Exceptions\DomainException;

final class InsufficientStockException extends DomainException
{
    public function __construct()
    {
        parent::__construct('Stock insuficiente para completar la operacion.');
    }
}
