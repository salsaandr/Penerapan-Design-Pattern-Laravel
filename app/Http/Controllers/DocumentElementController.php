<?php

namespace App\Http\Controllers;

use App\Models\DocumentElement;
use Illuminate\Http\Request;
use App\DesignPatterns\Visitor\TextElement;
use App\DesignPatterns\Visitor\ImageElement;
use App\DesignPatterns\Visitor\TableElement;

use App\DesignPatterns\Visitor\AnalyticsVisitor;
use App\DesignPatterns\Visitor\ExportObjectVisitor;
use App\DesignPatterns\Visitor\RenderComponentVisitor;

class DocumentElementController extends Controller
{
    public function index()
    {
        $elements = DocumentElement::latest()->get();

        return view(
            'elements.index',
            compact('elements')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'content' => 'required',
        ]);

        DocumentElement::create(
            $request->only([
                'type',
                'content',
            ])
        );

        return redirect('/visitor');
    }

    public function visitor($id, $action)
{
    $data = DocumentElement::findOrFail($id);

    switch ($data->type) {

        case 'text':

            $element = new TextElement(
                $data->content
            );

            break;

        case 'image':

            $element = new ImageElement(
                $data->content
            );

            break;

        case 'table':

            $rows = explode(
                "\n",
                trim($data->content)
            );

            $element = new TableElement(
                $rows
            );

            break;

        default:

            abort(404);
    }

    switch ($action) {

        case 'analytics':

            $visitor =
                new AnalyticsVisitor();

            break;

        case 'export':

            $visitor =
                new ExportObjectVisitor();

            break;

        case 'render':

            $visitor =
                new RenderComponentVisitor();

            break;

        default:

            abort(404);
    }

    $result =
        $element->accept($visitor);

    return view(
        'elements.result',
        compact(
            'data',
            'result',
            'action'
        )
    );
}
}
