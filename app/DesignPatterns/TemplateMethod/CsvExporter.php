<?php

namespace App\DesignPatterns\TemplateMethod;

class CsvExporter extends ExportTemplate
{
    protected function formatData($documents)
    {
        return $documents;
    }

    protected function generateFile($documents)
    {
        $filename = 'documents.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' =>
                "attachment; filename=$filename",
        ];

        $callback = function () use ($documents) {

            $file = fopen('php://output', 'w');

            fputcsv(
                $file,
                ['ID', 'Title', 'File Name']
            );

            foreach ($documents as $document) {

                fputcsv($file, [
                    $document->id,
                    $document->title,
                    $document->file_name,
                ]);
            }

            fclose($file);
        };

        return response()->stream(
            $callback,
            200,
            $headers
        );
    }
}