<?php

declare(strict_types=1);


namespace Inventory\Expiration\Application\DTOs;

use DateTimeImmutable;

final readonly class BatchRequest
{
    public function __construct(
        public string $productId,
        public string $locationId,
        public int $quantity,
        public DateTimeImmutable $expirationDate,
    ) {
    }
}
