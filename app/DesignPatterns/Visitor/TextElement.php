<?php

namespace App\DesignPatterns\Visitor;

class TextElement implements Visitable
{
    public function __construct(
        private string $content
    ) {}

    public function getContent()
    {
        return $this->content;
    }

    public function accept(Visitor $visitor)
    {
        return $visitor->visitText($this);
    }
}