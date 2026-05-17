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

final class AdjustStock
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
        if (! $request->reason) {
            throw new class('El ajuste requiere justificacion.') extends DomainException {
            };
        }

        $entry = $this->inventory->getByProductLocation($request->productId, $request->locationId);
        $type = $request->quantity >= 0 ? MovementType::ADJUST_IN : MovementType::ADJUST_OUT;
        $quantity = abs($request->quantity);

        if ($type === MovementType::ADJUST_OUT) {
            $this->calculator->assertCanDecrease($entry?->available() ?? 0, $quantity);
        }

        $this->transactions->transactional(function () use ($request, $type, $quantity): void {
            if ($type === MovementType::ADJUST_IN) {
                $this->inventory->incrementAvailable($request->productId, $request->locationId, $quantity);
            } else {
                $this->inventory->decrementAvailable($request->productId, $request->locationId, $quantity);
            }

            $this->movements->create(new StockMovement($request->productId, $request->locationId, $request->userId, null, new MovementType($type), new Quantity($quantity), $request->reason));
            $this->audit->record($request->userId, 'inventory', $request->productId, 'UPDATE', ['type' => $type, 'quantity' => $quantity, 'reason' => $request->reason]);
        });
    }
}
