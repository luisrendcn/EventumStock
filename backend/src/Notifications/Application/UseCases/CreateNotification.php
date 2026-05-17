<?php

declare(strict_types=1);


namespace Inventory\Notifications\Application\UseCases;

use Inventory\Notifications\Domain\Entities\StockNotification;
use Inventory\Notifications\Domain\Repositories\NotificationRepositoryInterface;
use Inventory\Notifications\Domain\ValueObjects\NotificationType;

final class CreateNotification
{
    public function __construct(private readonly NotificationRepositoryInterface $notifications)
    {
    }

    public function execute(string $productId, string $locationId, string $type, string $message): StockNotification
    {
        return $this->notifications->create(new StockNotification(self::uuid(), $productId, $locationId, new NotificationType($type), $message));
    }

    private static function uuid(): string
    {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));
    }
}
