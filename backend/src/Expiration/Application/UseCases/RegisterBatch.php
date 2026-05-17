<?php

declare(strict_types=1);


namespace Inventory\Expiration\Application\UseCases;

use DateTimeImmutable;
use Inventory\Expiration\Application\DTOs\BatchRequest;
use Inventory\Expiration\Domain\Entities\Batch;
use Inventory\Expiration\Domain\Repositories\BatchRepositoryInterface;

final class RegisterBatch
{
    public function __construct(private readonly BatchRepositoryInterface $batches)
    {
    }

    public function execute(BatchRequest $request): Batch
    {
        return $this->batches->create(new Batch(self::uuid(), $request->productId, $request->locationId, $request->quantity, $request->expirationDate, new DateTimeImmutable(), 0.0));
    }

    private static function uuid(): string
    {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));
    }
}
