<?php

declare(strict_types=1);


namespace Inventory\Shared\Infrastructure\Persistence;

use Illuminate\Support\Facades\DB;
use Inventory\Shared\Application\Contracts\AuditLogRepositoryInterface;

final class EloquentAuditLogRepository implements AuditLogRepositoryInterface
{
    public function record(?string $userId, string $entity, string $entityId, string $action, array $changes = []): void
    {
        DB::table('audit_log')->insert([
            'id' => (string) str()->uuid(),
            'user_id' => $userId,
            'entity' => $entity,
            'entity_id' => $entityId,
            'action' => $action,
            'changes' => json_encode($changes, JSON_THROW_ON_ERROR),
            'created_at' => now(),
        ]);
    }
}
