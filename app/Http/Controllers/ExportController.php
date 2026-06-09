<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FoodOrder;
use App\DesignPatterns\Strategy\ExportContext;
use App\DesignPatterns\Strategy\PdfExportStrategy;
use App\DesignPatterns\Strategy\ExcelExportStrategy;
use App\DesignPatterns\Strategy\CsvExportStrategy;

class ExportController extends Controller
{
    public function index()
    {
        return view('strategy.index');
    }

    public function export(Request $request)
    {
        $request->validate([
            'format' => 'required'
        ]);

        $data = FoodOrder::all()->map(function ($order) {
            return [
                'customer_name' => $order->customer_name,
                'status' => $order->status,
                'created_at' => $order->created_at->format('Y-m-d H:i')
            ];
        })->toArray();

        $context = new ExportContext();

        match ($request->input('format')) {
            'pdf' => $context->setStrategy(new PdfExportStrategy()),
            'excel' => $context->setStrategy(new ExcelExportStrategy()),
            'csv' => $context->setStrategy(new CsvExportStrategy()),
        };

        $result = $context->export($data);

        return back()->with('result', $result);
    }
}