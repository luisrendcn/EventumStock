<?php

declare(strict_types=1);


namespace Inventory\Predictions\Application\UseCases;

use Inventory\Predictions\Domain\Repositories\PredictionRepositoryInterface;

final class GetPredictionsByLocation
{
    public function __construct(private readonly PredictionRepositoryInterface $predictions)
    {
    }

    public function execute(?string $locationId): array
    {
        return $this->predictions->byLocation($locationId);
    }
}
