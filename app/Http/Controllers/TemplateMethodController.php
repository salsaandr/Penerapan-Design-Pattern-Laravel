<?php

namespace App\Http\Controllers;

use App\DesignPatterns\TemplateMethod\PdfExporter;
use App\DesignPatterns\TemplateMethod\CsvExporter;
use App\DesignPatterns\TemplateMethod\ExcelExporter;

class TemplateMethodController extends Controller
{
    public function index()
    {
        return view(
            'template-method.index'
        );
    }

    public function export($type)
    {
        switch ($type)
        {
            case 'pdf':
                $exporter =
                    new PdfExporter();
                break;

            case 'csv':
                $exporter =
                    new CsvExporter();
                break;

            case 'excel':
                $exporter =
                    new ExcelExporter();
                break;

            default:
                abort(404);
        }

        return $exporter->export();
    }
}