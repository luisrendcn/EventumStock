<?php

declare(strict_types=1);


namespace Inventory\Reservations\Infrastructure\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Inventory\Reservations\Application\UseCases\ReleaseExpiredReservations;

final class ReleaseExpiredReservationsJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function handle(ReleaseExpiredReservations $useCase): void
    {
        $useCase->execute();
    }
}
