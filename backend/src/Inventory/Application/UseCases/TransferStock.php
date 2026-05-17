<?php

declare(strict_types=1);


namespace Inventory\Inventory\Application\UseCases;

use Inventory\Inventory\Application\DTOs\TransferRequest;
use Inventory\Inventory\Domain\Entities\StockMovement;
use Inventory\Inventory\Domain\Repositories\InventoryRepositoryInterface;
use Inventory\Inventory\Domain\Repositories\StockMovementRepositoryInterface;
use Inventory\Inventory\Domain\Services\StockCalculator;
use Inventory\Inventory\Domain\ValueObjects\MovementType;
use Inventory\Inventory\Domain\ValueObjects\Quantity;
use Inventory\Shared\Application\Contracts\AuditLogRepositoryInterface;
use Inventory\Shared\Application\TransactionManagerInterface;
use Inventory\Shared\Domain\Exceptions\DomainException;

final class TransferStock
{
    public function __construct(
        private readonly InventoryRepositoryInterface $inventory,
        private readonly StockMovementRepositoryInterface $movements,
        private readonly TransactionManagerInterface $transactions,
        private readonly AuditLogRepositoryInterface $audit,
        private readonly StockCalculator $calculator = new StockCalculator(),
    ) {
    }

    public function execute(TransferRequest $request): string
    {
        if ($request->fromLocationId === $request->toLocationId) {
            throw new class('La sede origen y destino deben ser diferentes.') extends DomainException {
            };
        }

        $origin = $this->inventory->getByProductLocation($request->productId, $request->fromLocationId) ?? throw new class('Inventario origen no encontrado.') extends DomainException {
        };

        $this->calculator->assertCanDecrease($origin->available(), $request->quantity);
        $transferRef = self::uuid();

        $this->transactions->transactional(function () use ($request, $transferRef): void {
            $this->inventory->decrementAvailable($request->productId, $request->fromLocationId, $request->quantity);
            $this->inventory->incrementAvailable($request->productId, $request->toLocationId, $request->quantity);

            $this->movements->create(new StockMovement($request->productId, $request->fromLocationId, $request->userId, null, new MovementType(MovementType::TRANSFER_OUT), new Quantity($request->quantity), $request->reason, $transferRef));
            $this->movements->create(new StockMovement($request->productId, $request->toLocationId, $request->userId, null, new MovementType(MovementType::TRANSFER_IN), new Quantity($request->quantity), $request->reason, $transferRef));

            $this->audit->record($request->userId, 'stock_movements', $transferRef, 'CREATE', [
                'product_id' => $request->productId,
                'from_location_id' => $request->fromLocationId,
                'to_location_id' => $request->toLocationId,
                'quantity' => $request->quantity,
            ]);
        });

        return $transferRef;
    }

    private static function uuid(): string
    {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));
    }
}
