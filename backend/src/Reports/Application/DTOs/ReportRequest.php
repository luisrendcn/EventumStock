<?php

declare(strict_types=1);


namespace Inventory\Reports\Application\DTOs;

final readonly class ReportRequest
{
    public function __construct(public string $type, public string $format, public array $filters = [])
    {
    }
}
