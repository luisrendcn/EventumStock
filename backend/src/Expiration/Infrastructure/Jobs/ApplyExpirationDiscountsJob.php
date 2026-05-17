<?php

declare(strict_types=1);


namespace Inventory\Expiration\Infrastructure\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Inventory\Expiration\Application\UseCases\ApplyExpirationDiscounts;

final class ApplyExpirationDiscountsJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function handle(ApplyExpirationDiscounts $useCase): void
    {
        $useCase->execute();
    }
}
