<?php

declare(strict_types=1);


namespace Inventory\Products\Application\UseCases;

use Inventory\Products\Domain\Repositories\ProductRepositoryInterface;
use Inventory\Shared\Application\Contracts\AuditLogRepositoryInterface;
use Inventory\Shared\Domain\Exceptions\DomainException;

final class DeactivateProduct
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
        private readonly AuditLogRepositoryInterface $audit,
    ) {
    }

    public function execute(string $id, ?string $userId = null): void
    {
        $product = $this->products->findById($id) ?? throw new class('Producto no encontrado.') extends DomainException {
        };

        $product->deactivate();
        $this->products->deactivate($id);
        $this->audit->record($userId, 'products', $id, 'DEACTIVATE');
    }
}
