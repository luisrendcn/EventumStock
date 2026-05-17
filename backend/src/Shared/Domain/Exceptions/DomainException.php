<?php

declare(strict_types=1);


namespace Inventory\Shared\Domain\Exceptions;

abstract class DomainException extends \DomainException
{
    public function httpStatus(): int
    {
        return 422;
    }
}
