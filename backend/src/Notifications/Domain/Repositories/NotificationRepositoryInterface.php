<?php

declare(strict_types=1);


namespace Inventory\Notifications\Domain\Repositories;

use Inventory\Notifications\Domain\Entities\StockNotification;

interface NotificationRepositoryInterface
{
    public function create(StockNotification $notification): StockNotification;

    public function markAsRead(string $id): void;

    public function unread(?string $locationId): array;
}
