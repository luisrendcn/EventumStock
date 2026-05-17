<?php

declare(strict_types=1);


namespace Inventory\Predictions\Application\DTOs;

final readonly class PredictionResponse
{
    public function __construct(public array $data)
    {
    }
}
