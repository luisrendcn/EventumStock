<?php

declare(strict_types=1);


namespace Inventory\Products\Infrastructure\Persistence;

use Inventory\Products\Domain\Entities\Category;
use Inventory\Products\Domain\Repositories\CategoryRepositoryInterface;
use Inventory\Products\Infrastructure\Persistence\Models\CategoryModel;

final class EloquentCategoryRepository implements CategoryRepositoryInterface
{
    public function findById(string $id): ?Category
    {
        $model = CategoryModel::query()->find($id);

        return $model ? new Category($model->id, $model->name, $model->description, (bool) $model->is_active) : null;
    }
}
