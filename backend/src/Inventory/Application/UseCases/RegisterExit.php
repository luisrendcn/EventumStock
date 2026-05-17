<?php

declare(strict_types=1);


namespace Inventory\Inventory\Application\UseCases;

use Inventory\Inventory\Application\DTOs\RegisterMovementRequest;
use Inventory\Inventory\Domain\Entities\StockMovement;
use Inventory\Inventory\Domain\Repositories\InventoryRepositoryInterface;
use Inventory\Inventory\Domain\Repositories\StockMovementRepositoryInterface;
use Inventory\Inventory\Domain\Services\StockCalculator;
use Inventory\Inventory\Domain\ValueObjects\MovementType;
use Inventory\Inventory\Domain\ValueObjects\Quantity;
use Inventory\Shared\Application\Contracts\AuditLogRepositoryInterface;
use Inventory\Shared\Application\TransactionManagerInterface;
use Inventory\Shared\Domain\Exceptions\DomainException;

final class RegisterExit
{
    public function __construct(
        private readonly InventoryRepositoryInterface $inventory,
        private readonly StockMovementRepositoryInterface $movements,
        private readonly TransactionManagerInterface $transactions,
        private readonly AuditLogRepositoryInterface $audit,
        private readonly StockCalculator $calculator = new StockCalculator(),
    ) {
    }

    public function execute(RegisterMovementRequest $request): void
    {
        $entry = $this->inventory->getByProductLocation($request->productId, $request->locationId) ?? throw new class('Inventario no encontrado.') extends DomainException {
        };

        $this->calculator->assertCanDecrease($entry->available(), $request->quantity);

        $this->transactions->transactional(function () use ($request): void {
            $this->inventory->decrementAvailable($request->productId, $request->locationId, $request->quantity);
            $this->movements->create(new StockMovement($request->productId, $request->locationId, $request->userId, $request->batchId, new MovementType(MovementType::OUT), new Quantity($request->quantity), $request->reason));
            $this->audit->record($request->userId, 'inventory', $request->productId, 'UPDATE', ['type' => MovementType::OUT, 'quantity' => $request->quantity]);
        });
    }
}
