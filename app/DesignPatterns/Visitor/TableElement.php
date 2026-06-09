<?php

namespace App\DesignPatterns\Visitor;

class TableElement implements Visitable
{
    public function __construct(
        private array $rows
    ) {}

    public function getRows()
    {
        return $this->rows;
    }

    public function accept(Visitor $visitor)
    {
        return $visitor->visitTable($this);
    }
}