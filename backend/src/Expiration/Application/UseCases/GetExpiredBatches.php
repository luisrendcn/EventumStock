<?php

declare(strict_types=1);


namespace Inventory\Expiration\Application\UseCases;

use Inventory\Expiration\Domain\Repositories\BatchRepositoryInterface;

final class GetExpiredBatches
{
    public function __construct(private readonly BatchRepositoryInterface $batches)
    {
    }

    public function execute(): array
    {
        return $this->batches->expired();
    }
}
