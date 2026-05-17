<?php

use Illuminate\Support\Facades\Schedule;
use Inventory\Expiration\Infrastructure\Jobs\ApplyExpirationDiscountsJob;
use Inventory\Predictions\Infrastructure\Jobs\RecalculatePredictionsJob;
use Inventory\Reservations\Infrastructure\Jobs\ReleaseExpiredReservationsJob;
use Inventory\Shared\Infrastructure\Jobs\GenerateLowStockNotificationsJob;

Schedule::job(new ReleaseExpiredReservationsJob())->everyFiveMinutes();
Schedule::job(new RecalculatePredictionsJob())->dailyAt('02:00');
Schedule::job(new ApplyExpirationDiscountsJob())->dailyAt('06:00');
Schedule::job(new GenerateLowStockNotificationsJob())->everyThirtyMinutes();
