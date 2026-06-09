<?php

namespace App\DesignPatterns\Visitor;

class ImageElement implements Visitable
{
    public function __construct(
        private string $source
    ) {}

    public function getSource()
    {
        return $this->source;
    }

    public function accept(Visitor $visitor)
    {
        return $visitor->visitImage($this);
    }
}