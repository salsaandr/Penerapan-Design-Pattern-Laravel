<?php

namespace App\Http\Controllers;

use App\Models\Document;

use App\DesignPatterns\Visitor\DocumentElement;
use App\DesignPatterns\Visitor\FileSizeVisitor;
use App\DesignPatterns\Visitor\WordCountVisitor;
use App\DesignPatterns\Visitor\ReadingTimeVisitor;

class AnalyticsController extends Controller
{
    public function show(Document $document)
{
    $element = new DocumentElement($document);

    $size = $element->accept(
        new FileSizeVisitor()
    );

    $wordCount = $element->accept(
        new WordCountVisitor()
    );

    $readingTime = $element->accept(
        new ReadingTimeVisitor()
    );

    return view(
        'analytics',
        compact(
            'document',
            'size',
            'wordCount',
            'readingTime'
        )
    );
}
}