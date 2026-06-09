<?php

namespace App\DesignPatterns\TemplateMethod;

use Barryvdh\DomPDF\Facade\Pdf;

class PdfExporter extends ExportTemplate
{
    protected function formatData($documents)
    {
        return $documents;
    }

    protected function generateFile($documents)
    {
        $pdf = Pdf::loadView(
            'exports.pdf',
            compact('documents')
        );

        return $pdf->download(
            'document-report.pdf'
        );
    }
}