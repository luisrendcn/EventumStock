<?php

declare(strict_types=1);


namespace Inventory\Reservations\Domain\Exceptions;

use Inventory\Shared\Domain\Exceptions\DomainException;

final class ReservationStockException extends DomainException
{
    public function __construct()
    {
        parent::__construct('No hay stock suficiente para crear la reserva.');
    }
}
