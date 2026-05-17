<?php

declare(strict_types=1);


namespace Inventory\Reports\Domain\Repositories;

interface ReportRepositoryInterface
{
    public function movements(array $filters): array;

    public function stockout(array $filters): array;

    public function expiring(array $filters): array;
}
