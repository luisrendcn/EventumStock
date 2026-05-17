<?php

declare(strict_types=1);


namespace Inventory\Inventory\Application\DTOs;

final readonly class StockResponse
{
    public function __construct(public array $data)
    {
    }

    public function toArray(): array
    {
        return $this->data;
    }
}
