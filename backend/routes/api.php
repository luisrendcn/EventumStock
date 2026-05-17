<?php

use Illuminate\Support\Facades\Route;
use Inventory\Auth\Infrastructure\Http\AuthController;
use Inventory\Expiration\Infrastructure\Http\ExpirationController;
use Inventory\Inventory\Infrastructure\Http\InventoryController;
use Inventory\Notifications\Infrastructure\Http\NotificationController;
use Inventory\Predictions\Infrastructure\Http\PredictionController;
use Inventory\Products\Infrastructure\Http\ProductController;
use Inventory\Reports\Infrastructure\Http\ReportController;
use Inventory\Reservations\Infrastructure\Http\ReservationController;

Route::prefix('auth')->group(function (): void {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->middleware('jwt.auth');
    Route::post('refresh', [AuthController::class, 'refresh'])->middleware('jwt.auth');
});

Route::middleware(['jwt.auth'])->group(function (): void {
    Route::get('products/barcode/{code}', [ProductController::class, 'barcode']);
    Route::apiResource('products', ProductController::class)->except(['create', 'edit']);

    Route::get('inventory', [InventoryController::class, 'index']);
    Route::get('inventory/consolidated', [InventoryController::class, 'index']);
    Route::get('inventory/movements', [InventoryController::class, 'movements']);
    Route::get('inventory/movements/{productId}', [InventoryController::class, 'movements']);
    Route::post('inventory/entry', [InventoryController::class, 'entry'])->middleware('location.scope');
    Route::post('inventory/exit', [InventoryController::class, 'exit'])->middleware('location.scope');
    Route::post('inventory/adjust', [InventoryController::class, 'adjust'])->middleware('location.scope');
    Route::post('inventory/transfer', [InventoryController::class, 'transfer'])->middleware('location.scope');
    Route::get('inventory/{locationId}', [InventoryController::class, 'byLocation'])->middleware('location.scope');

    Route::post('reservations', [ReservationController::class, 'store']);
    Route::delete('reservations/{id}', [ReservationController::class, 'destroy']);

    Route::get('expiration/batches', [ExpirationController::class, 'batches']);
    Route::post('expiration/batches', [ExpirationController::class, 'store']);
    Route::get('expiration/expiring', [ExpirationController::class, 'expiring']);
    Route::get('expiration/expired', [ExpirationController::class, 'expired']);

    Route::get('notifications', [NotificationController::class, 'index']);
    Route::patch('notifications/{id}/read', [NotificationController::class, 'read']);

    Route::get('predictions', [PredictionController::class, 'index']);
    Route::get('predictions/{locationId}', [PredictionController::class, 'byLocation']);

    Route::get('reports/movements', [ReportController::class, 'movements']);
    Route::get('reports/stockout', [ReportController::class, 'stockout']);
    Route::get('reports/expiring', [ReportController::class, 'expiring']);
    Route::post('reports/export', [ReportController::class, 'export']);
});
