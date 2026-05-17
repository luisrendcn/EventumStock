<?php

declare(strict_types=1);


namespace Inventory\Notifications\Application\UseCases;

use Inventory\Notifications\Domain\Repositories\NotificationRepositoryInterface;

final class GetUnreadNotifications
{
    public function __construct(private readonly NotificationRepositoryInterface $notifications)
    {
    }

    public function execute(?string $locationId): array
    {
        return $this->notifications->unread($locationId);
    }
}
