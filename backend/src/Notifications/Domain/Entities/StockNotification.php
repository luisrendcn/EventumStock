<?php

declare(strict_types=1);


namespace Inventory\Notifications\Domain\Entities;

use Inventory\Notifications\Domain\ValueObjects\NotificationType;

final readonly class StockNotification
{
    public function __construct(
        public string $id,
        public string $productId,
        public string $locationId,
        public NotificationType $type,
        public string $message,
        public bool $isRead = false,
    ) {
    }
}
