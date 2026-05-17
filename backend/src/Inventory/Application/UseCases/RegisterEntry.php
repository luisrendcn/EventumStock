<?php

declare(strict_types=1);


namespace Inventory\Inventory\Application\UseCases;

use Inventory\Inventory\Application\DTOs\RegisterMovementRequest;
use Inventory\Inventory\Domain\Entities\StockMovement;
use Inventory\Inventory\Domain\Repositories\InventoryRepositoryInterface;
use Inventory\Inventory\Domain\Repositories\StockMovementRepositoryInterface;
use Inventory\Inventory\Domain\ValueObjects\MovementType;
use Inventory\Inventory\Domain\ValueObjects\Quantity;
use Inventory\Shared\Application\Contracts\AuditLogRepositoryInterface;
use Inventory\Shared\Application\TransactionManagerInterface;

final class RegisterEntry
{
    public function __construct(
        private readonly InventoryRepositoryInterface $inventory,
        private readonly StockMovementRepositoryInterface $movements,
        private readonly TransactionManagerInterface $transactions,
        private readonly AuditLogRepositoryInterface $audit,
    ) {
    }

    public function execute(RegisterMovementRequest $request): void
    {
        $this->transactions->transactional(function () use ($request): void {
            $this->inventory->incrementAvailable($request->productId, $request->locationId, $request->quantity);
            $this->movements->create(new StockMovement($request->productId, $request->locationId, $request->userId, $request->batchId, new MovementType(MovementType::IN), new Quantity($request->quantity), $request->reason));
            $this->audit->record($request->userId, 'inventory', $request->productId, 'CREATE', ['type' => MovementType::IN, 'quantity' => $request->quantity]);
        });
    }
}
