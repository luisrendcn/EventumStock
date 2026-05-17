<?php

declare(strict_types=1);


namespace Inventory\Products\Domain\Exceptions;

use Inventory\Shared\Domain\Exceptions\DomainException;

final class ProductHasTransactionsException extends DomainException
{
    public function __construct()
    {
        parent::__construct('El producto tiene movimientos asociados y no puede eliminarse fisicamente.');
    }
}
