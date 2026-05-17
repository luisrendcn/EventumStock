<?php

declare(strict_types=1);


namespace Inventory\Expiration\Domain\Entities;

use DateTimeImmutable;

final readonly class Batch
{
    public function __construct(
        public string $id,
        public string $productId,
        public string $locationId,
        public int $quantity,
        public DateTimeImmutable $expirationDate,
        public DateTimeImmutable $entryDate,
        public float $discountPct,
    ) {
    }
}
