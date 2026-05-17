<?php

declare(strict_types=1);


namespace Inventory\Products\Domain\Exceptions;

use Inventory\Shared\Domain\Exceptions\DomainException;

final class ProductAlreadyInactiveException extends DomainException
{
    public function __construct()
    {
        parent::__construct('El producto ya esta inactivo.');
    }
}
