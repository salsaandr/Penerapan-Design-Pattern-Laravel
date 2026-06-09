<?php

namespace App\DesignPatterns\Visitor;

use App\Models\Document;

class DocumentElement implements Visitable
{
    public function __construct(
        private Document $document
    ) {
    }

    public function getDocument()
    {
        return $this->document;
    }

    public function accept(Visitor $visitor)
    {
        return $visitor->visit($this);
    }
}