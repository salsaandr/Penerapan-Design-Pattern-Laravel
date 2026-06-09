<?php

namespace App\DesignPatterns\Visitor;

interface Visitor
{
    public function visitText(TextElement $element);

    public function visitImage(ImageElement $element);

    public function visitTable(TableElement $element);
}