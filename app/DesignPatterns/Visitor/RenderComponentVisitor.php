<?php

namespace App\DesignPatterns\Visitor;

class RenderComponentVisitor implements Visitor
{
    public function visitText(TextElement $element)
    {
        return "<p>{$element->getContent()}</p>";
    }

    public function visitImage(ImageElement $element)
    {
        return "<img src='{$element->getSource()}' width='200'>";
    }

    public function visitTable(TableElement $element)
    {
        return "<table border='1'>
                    <tr>
                        <td>Total Rows</td>
                        <td>" .
                            count($element->getRows()) .
                        "</td>
                    </tr>
                </table>";
    }
}