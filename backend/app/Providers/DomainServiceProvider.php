<?php

declare(strict_types=1);


namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Inventory\Auth\Domain\Repositories\UserRepositoryInterface;
use Inventory\Auth\Infrastructure\Persistence\EloquentUserRepository;
use Inventory\Auth\Infrastructure\Security\JwtTokenService;
use Inventory\Auth\Infrastructure\Security\LaravelPasswordHasher;
use Inventory\Expiration\Domain\Repositories\BatchRepositoryInterface;
use Inventory\Expiration\Infrastructure\Persistence\EloquentBatchRepository;
use Inventory\Inventory\Domain\Repositories\InventoryRepositoryInterface;
use Inventory\Inventory\Domain\Repositories\StockMovementRepositoryInterface;
use Inventory\Inventory\Infrastructure\Persistence\EloquentInventoryRepository;
use Inventory\Inventory\Infrastructure\Persistence\EloquentStockMovementRepository;
use Inventory\Notifications\Domain\Repositories\NotificationRepositoryInterface;
use Inventory\Notifications\Infrastructure\Persistence\EloquentNotificationRepository;
use Inventory\Predictions\Domain\Repositories\PredictionRepositoryInterface;
use Inventory\Predictions\Infrastructure\Persistence\EloquentPredictionRepository;
use Inventory\Products\Domain\Repositories\CategoryRepositoryInterface;
use Inventory\Products\Domain\Repositories\ProductRepositoryInterface;
use Inventory\Products\Infrastructure\Persistence\EloquentCategoryRepository;
use Inventory\Products\Infrastructure\Persistence\EloquentProductRepository;
use Inventory\Reports\Domain\Repositories\ReportRepositoryInterface;
use Inventory\Reports\Infrastructure\Persistence\EloquentReportRepository;
use Inventory\Reservations\Domain\Repositories\ReservationRepositoryInterface;
use Inventory\Reservations\Infrastructure\Persistence\EloquentReservationRepository;
use Inventory\Shared\Application\Contracts\AuditLogRepositoryInterface;
use Inventory\Shared\Application\Contracts\PasswordHasherInterface;
use Inventory\Shared\Application\Contracts\TokenServiceInterface;
use Inventory\Shared\Application\TransactionManagerInterface;
use Inventory\Shared\Infrastructure\Persistence\EloquentAuditLogRepository;
use Inventory\Shared\Infrastructure\Persistence\EloquentTransactionManager;

final class DomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TransactionManagerInterface::class, EloquentTransactionManager::class);
        $this->app->bind(AuditLogRepositoryInterface::class, EloquentAuditLogRepository::class);
        $this->app->bind(PasswordHasherInterface::class, LaravelPasswordHasher::class);
        $this->app->bind(TokenServiceInterface::class, JwtTokenService::class);

        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(ProductRepositoryInterface::class, EloquentProductRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class, EloquentCategoryRepository::class);
        $this->app->bind(InventoryRepositoryInterface::class, EloquentInventoryRepository::class);
        $this->app->bind(StockMovementRepositoryInterface::class, EloquentStockMovementRepository::class);
        $this->app->bind(ReservationRepositoryInterface::class, EloquentReservationRepository::class);
        $this->app->bind(BatchRepositoryInterface::class, EloquentBatchRepository::class);
        $this->app->bind(PredictionRepositoryInterface::class, EloquentPredictionRepository::class);
        $this->app->bind(NotificationRepositoryInterface::class, EloquentNotificationRepository::class);
        $this->app->bind(ReportRepositoryInterface::class, EloquentReportRepository::class);
    }
}
