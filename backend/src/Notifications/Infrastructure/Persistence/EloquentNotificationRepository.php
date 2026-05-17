<?php

declare(strict_types=1);


namespace Inventory\Notifications\Infrastructure\Persistence;

use Illuminate\Support\Facades\DB;
use Inventory\Notifications\Domain\Entities\StockNotification;
use Inventory\Notifications\Domain\Repositories\NotificationRepositoryInterface;

final class EloquentNotificationRepository implements NotificationRepositoryInterface
{
    public function create(StockNotification $notification): StockNotification
    {
        DB::table('notifications')->insert([
            'id' => $notification->id,
            'product_id' => $notification->productId,
            'location_id' => $notification->locationId,
            'type' => $notification->type->value,
            'message' => $notification->message,
            'is_read' => $notification->isRead,
            'created_at' => now(),
        ]);

        return $notification;
    }

    public function markAsRead(string $id): void
    {
        DB::table('notifications')->where('id', $id)->update(['is_read' => true]);
    }

    public function unread(?string $locationId): array
    {
        return DB::table('notifications')->where('is_read', false)->when($locationId, fn ($query) => $query->where('location_id', $locationId))->orderByDesc('created_at')->get()->toArray();
    }
}
