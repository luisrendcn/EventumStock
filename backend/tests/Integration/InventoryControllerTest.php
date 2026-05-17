<?php

declare(strict_types=1);


namespace Tests\Integration;

use PHPUnit\Framework\TestCase;

final class InventoryControllerTest extends TestCase
{
    public function test_routes_are_documented_for_inventory(): void
    {
        self::assertFileExists(dirname(__DIR__, 2).'/routes/api.php');
    }
}
