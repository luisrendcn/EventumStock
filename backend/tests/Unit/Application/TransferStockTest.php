<?php

declare(strict_types=1);


namespace Tests\Unit\Application;

use Inventory\Inventory\Application\DTOs\TransferRequest;
use Inventory\Inventory\Application\UseCases\TransferStock;
use Inventory\Inventory\Domain\Entities\InventoryEntry;
use Inventory\Inventory\Domain\Entities\StockMovement;
use Inventory\Inventory\Domain\Exceptions\InsufficientStockException;
use Inventory\Inventory\Domain\Repositories\InventoryRepositoryInterface;
use Inventory\Inventory\Domain\Repositories\StockMovementRepositoryInterface;
use Inventory\Shared\Application\Contracts\AuditLogRepositoryInterface;
use Inventory\Shared\Application\TransactionManagerInterface;
use PHPUnit\Framework\TestCase;

final class TransferStockTest extends TestCase
{
    public function test_it_rejects_transfer_without_stock(): void
    {
        $this->expectException(InsufficientStockException::class);

        $inventory = new class implements InventoryRepositoryInterface {
            public function getByProductLocation(string $productId, string $locationId): ?InventoryEntry { return new InventoryEntry($productId, $locationId, 1, 0); }
            public function upsertAvailable(string $productId, string $locationId, int $available): void {}
            public function incrementAvailable(string $productId, string $locationId, int $quantity): void {}
            public function decrementAvailable(string $productId, string $locationId, int $quantity): void {}
            public function incrementReserved(string $productId, string $locationId, int $quantity): void {}
            public function decrementReserved(string $productId, string $locationId, int $quantity): void {}
            public function listByLocation(?string $locationId, int $perPage = 15): array { return []; }
        };
        $movements = new class implements StockMovementRepositoryInterface {
            public function create(StockMovement $movement): void {}
            public function history(array $filters, int $perPage = 15): array { return []; }
            public function countOutMovements(string $productId, string $locationId, int $days): int { return 0; }
            public function sumOutQuantity(string $productId, string $locationId, int $days): int { return 0; }
        };
        $tx = new class implements TransactionManagerInterface { public function transactional(callable $operation): mixed { return $operation(); } };
        $audit = new class implements AuditLogRepositoryInterface { public function record(?string $userId, string $entity, string $entityId, string $action, array $changes = []): void {} };

        (new TransferStock($inventory, $movements, $tx, $audit))->execute(new TransferRequest('product', 'origin', 'dest', 'user', 5));
    }
}
