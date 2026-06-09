<?php

namespace App\DesignPatterns\Strategy;

class PdfExportStrategy implements ExportStrategy
{
    public function export(array $data)
    {
        return "Exporting to PDF... (" . count($data) . " records)";
    }
}