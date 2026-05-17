<?php

declare(strict_types=1);


namespace Inventory\Inventory\Domain\Entities;

use Inventory\Inventory\Domain\ValueObjects\MovementType;
use Inventory\Inventory\Domain\ValueObjects\Quantity;

final readonly class StockMovement
{
    public function __construct(
        public string $productId,
        public string $locationId,
        public string $userId,
        public ?string $batchId,
        public MovementType $type,
        public Quantity $quantity,
        public ?string $reason,
        public ?string $transferRef = null,
    ) {
    }
}
