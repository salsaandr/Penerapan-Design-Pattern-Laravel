<?php

namespace App\DesignPatterns\Visitor;

class AnalyticsVisitor implements Visitor
{
    public function visitText(TextElement $element)
    {
        return [
            'type' => 'text',
            'word_count' => str_word_count(
                $element->getContent()
            )
        ];
    }

    public function visitImage(ImageElement $element)
    {
        return [
            'type' => 'image',
            'source_length' =>
                strlen($element->getSource())
        ];
    }

    public function visitTable(
        TableElement $element
    )
    {
        $html = "<table border='1'>";

        foreach ($element->getRows() as $row)
        {
            $html .= "<tr>";

            foreach (explode(',', $row) as $cell)
            {
                $html .= "<td>{$cell}</td>";
            }

            $html .= "</tr>";
        }

        $html .= "</table>";

        return $html;
    }
}