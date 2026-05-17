<?php

declare(strict_types=1);


namespace Inventory\Inventory\Application\DTOs;

final readonly class RegisterMovementRequest
{
    public function __construct(
        public string $productId,
        public string $locationId,
        public string $userId,
        public int $quantity,
        public ?string $batchId = null,
        public ?string $reason = null,
    ) {
    }
}
