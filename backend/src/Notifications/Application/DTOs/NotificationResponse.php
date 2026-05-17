<?php

declare(strict_types=1);


namespace Inventory\Notifications\Application\DTOs;

final readonly class NotificationResponse
{
    public function __construct(public array $data)
    {
    }
}
