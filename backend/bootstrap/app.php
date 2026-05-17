<?php

use App\Providers\DomainServiceProvider;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Configuration\Schedule;
use Illuminate\Http\Request;
use Inventory\Expiration\Infrastructure\Jobs\ApplyExpirationDiscountsJob;
use Inventory\Predictions\Infrastructure\Jobs\RecalculatePredictionsJob;
use Inventory\Reservations\Infrastructure\Jobs\ReleaseExpiredReservationsJob;
use Inventory\Shared\Domain\Exceptions\DomainException;
use Inventory\Shared\Infrastructure\Jobs\GenerateLowStockNotificationsJob;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'jwt.auth' => Tymon\JWTAuth\Http\Middleware\Authenticate::class,
            'location.scope' => Inventory\Shared\Infrastructure\Middleware\LocationScopeMiddleware::class,
        ]);
    })
    ->withSchedule(function (Schedule $schedule): void {
        $schedule->job(new ReleaseExpiredReservationsJob())->everyFiveMinutes();
        $schedule->job(new RecalculatePredictionsJob())->dailyAt('02:00');
        $schedule->job(new ApplyExpirationDiscountsJob())->dailyAt('06:00');
        $schedule->job(new GenerateLowStockNotificationsJob())->everyThirtyMinutes();
    })
    ->withProviders([
        DomainServiceProvider::class,
    ])
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (DomainException $e, Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            return response()->json([
                'message' => $e->getMessage(),
                'error' => class_basename($e),
            ], $e->httpStatus());
        });
    })
    ->create();
