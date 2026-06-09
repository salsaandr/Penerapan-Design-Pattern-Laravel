<?php

namespace App\DesignPatterns\TemplateMethod;

class ExcelExporter extends ExportTemplate
{
    protected function formatData($documents)
    {
        return $documents;
    }

    protected function generateFile($documents)
    {
        $content = "ID\tTitle\tFile Name\n";

        foreach ($documents as $document)
        {
            $content .=
                $document->id . "\t" .
                $document->title . "\t" .
                $document->file_name . "\n";
        }

        return response(
            $content,
            200,
            [
                'Content-Type' =>
                    'application/vnd.ms-excel',

                'Content-Disposition' =>
                    'attachment; filename=documents.xls'
            ]
        );
    }
}