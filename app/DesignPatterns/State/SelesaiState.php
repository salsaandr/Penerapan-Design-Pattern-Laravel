<?php

namespace App\DesignPatterns\State;

class SelesaiState implements OrderState
{
    public function next(): OrderState
    {
        return $this;
    }

    public function getStatus(): string
    {
        return 'Selesai';
    }
}