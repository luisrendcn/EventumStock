<?php

declare(strict_types=1);


namespace Inventory\Products\Domain\Repositories;

use Inventory\Products\Domain\Entities\Category;

interface CategoryRepositoryInterface
{
    public function findById(string $id): ?Category;
}
