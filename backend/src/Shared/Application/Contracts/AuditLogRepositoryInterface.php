<?php

declare(strict_types=1);


namespace Inventory\Shared\Application\Contracts;

interface AuditLogRepositoryInterface
{
    public function record(?string $userId, string $entity, string $entityId, string $action, array $changes = []): void;
}
