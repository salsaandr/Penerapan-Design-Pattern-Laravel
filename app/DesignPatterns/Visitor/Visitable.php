<?php

namespace App\DesignPatterns\Visitor;

interface Visitable
{
    public function accept(Visitor $visitor);
}