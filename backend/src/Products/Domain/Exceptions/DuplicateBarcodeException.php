<?php

declare(strict_types=1);


namespace Inventory\Products\Domain\Exceptions;

use Inventory\Shared\Domain\Exceptions\DomainException;

final class DuplicateBarcodeException extends DomainException
{
    public function __construct()
    {
        parent::__construct('El codigo de barras ya esta registrado.');
    }
}
