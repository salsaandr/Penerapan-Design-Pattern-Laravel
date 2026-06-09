<?php

namespace App\DesignPatterns\Visitor;

class ExportObjectVisitor implements Visitor
{
    public function visitText(TextElement $element)
    {
        return [
            'type' => 'text',
            'content' => $element->getContent()
        ];
    }

    public function visitImage(ImageElement $element)
    {
        return [
            'type' => 'image',
            'source' => $element->getSource()
        ];
    }

    public function visitTable(TableElement $element)
    {
        return [
            'type' => 'table',
            'rows' => $element->getRows()
        ];
    }
}