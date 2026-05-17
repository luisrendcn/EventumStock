<?php

declare(strict_types=1);


namespace Inventory\Reports\Infrastructure\Exporters;

final class PdfExporter
{
    public function export(array $rows): string
    {
        return base64_encode(json_encode($rows, JSON_THROW_ON_ERROR));
    }
}
