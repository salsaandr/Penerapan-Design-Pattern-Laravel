<?php

namespace App\DesignPatterns\Strategy;

class CsvExportStrategy implements ExportStrategy
{
    public function export(array $data)
    {
        return "Exporting to CSV... (" . count($data) . " records)";
    }
}