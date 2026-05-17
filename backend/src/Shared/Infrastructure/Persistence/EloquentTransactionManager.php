<?php

declare(strict_types=1);


namespace Inventory\Shared\Infrastructure\Persistence;

use Illuminate\Support\Facades\DB;
use Inventory\Shared\Application\TransactionManagerInterface;

final class EloquentTransactionManager implements TransactionManagerInterface
{
    public function transactional(callable $operation): mixed
    {
        return DB::transaction($operation);
    }
}
