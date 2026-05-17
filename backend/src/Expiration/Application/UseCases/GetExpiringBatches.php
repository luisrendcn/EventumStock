<?php

declare(strict_types=1);


namespace Inventory\Expiration\Application\UseCases;

use Inventory\Expiration\Domain\Repositories\BatchRepositoryInterface;

final class GetExpiringBatches
{
    public function __construct(private readonly BatchRepositoryInterface $batches)
    {
    }

    public function execute(int $days = 15): array
    {
        return $this->batches->expiringWithin($days);
    }
}
