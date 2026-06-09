<?php

namespace App\DesignPatterns\Strategy;

class ExcelExportStrategy implements ExportStrategy
{
    public function export(array $data)
    {
        return "Exporting to Excel... (" . count($data) . " records)";
    }
}