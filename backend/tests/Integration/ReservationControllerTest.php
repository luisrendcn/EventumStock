<?php

declare(strict_types=1);


namespace Tests\Integration;

use PHPUnit\Framework\TestCase;

final class ReservationControllerTest extends TestCase
{
    public function test_reservation_controller_exists(): void
    {
        self::assertFileExists(dirname(__DIR__, 2).'/src/Reservations/Infrastructure/Http/ReservationController.php');
    }
}
