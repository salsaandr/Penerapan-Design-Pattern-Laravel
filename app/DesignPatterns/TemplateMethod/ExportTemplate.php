<?php

namespace App\DesignPatterns\TemplateMethod;

use App\Models\Document;

abstract class ExportTemplate
{
    final public function export()
    {
        $data = $this->getData();

        $formattedData = $this->formatData(
            $data
        );

        return $this->generateFile(
            $formattedData
        );
    }

    protected function getData()
    {
        return Document::all();
    }

    abstract protected function formatData(
        $documents
    );

    abstract protected function generateFile(
        $data
    );
}