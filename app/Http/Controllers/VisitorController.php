<?php

namespace App\Http\Controllers;

use App\DesignPatterns\Visitor\TextElement;
use App\DesignPatterns\Visitor\ImageElement;
use App\DesignPatterns\Visitor\TableElement;

use App\DesignPatterns\Visitor\AnalyticsVisitor;
use App\DesignPatterns\Visitor\ExportObjectVisitor;
use App\DesignPatterns\Visitor\RenderComponentVisitor;

class VisitorController extends Controller
{
    public function index()
    {
        $text = new TextElement(
            "Laravel adalah framework PHP yang sangat populer untuk pengembangan web."
        );

        $image = new ImageElement(
            "https://picsum.photos/200"
        );

        $table = new TableElement([
            ['A', 'B'],
            ['C', 'D'],
            ['E', 'F']
        ]);

        $analyticsVisitor = new AnalyticsVisitor();
        $exportVisitor = new ExportObjectVisitor();
        $renderVisitor = new RenderComponentVisitor();

        return view('visitor-demo', [
            'textAnalytics' => $text->accept($analyticsVisitor),
            'imageAnalytics' => $image->accept($analyticsVisitor),
            'tableAnalytics' => $table->accept($analyticsVisitor),

            'textExport' => $text->accept($exportVisitor),
            'imageExport' => $image->accept($exportVisitor),
            'tableExport' => $table->accept($exportVisitor),

            'textRender' => $text->accept($renderVisitor),
            'imageRender' => $image->accept($renderVisitor),
            'tableRender' => $table->accept($renderVisitor),
        ]);
    }
}