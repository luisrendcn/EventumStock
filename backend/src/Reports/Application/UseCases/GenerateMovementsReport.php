<?php

declare(strict_types=1);


namespace Inventory\Reports\Application\UseCases;

use Inventory\Reports\Domain\Repositories\ReportRepositoryInterface;

final class GenerateMovementsReport
{
    public function __construct(private readonly ReportRepositoryInterface $reports)
    {
    }

    public function execute(array $filters = []): array
    {
        return $this->reports->movements($filters);
    }
}
