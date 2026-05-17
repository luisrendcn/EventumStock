<?php

declare(strict_types=1);


namespace Inventory\Notifications\Application\UseCases;

use Inventory\Notifications\Domain\Repositories\NotificationRepositoryInterface;

final class MarkAsRead
{
    public function __construct(private readonly NotificationRepositoryInterface $notifications)
    {
    }

    public function execute(string $id): void
    {
        $this->notifications->markAsRead($id);
    }
}
