<?php

declare(strict_types=1);


namespace Inventory\Inventory\Application\DTOs;

final readonly class TransferRequest
{
    public function __construct(
        public string $productId,
        public string $fromLocationId,
        public string $toLocationId,
        public string $userId,
        public int $quantity,
        public ?string $reason = null,
    ) {
    }
}
