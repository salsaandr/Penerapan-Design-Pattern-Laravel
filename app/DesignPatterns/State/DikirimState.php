<?php

namespace App\DesignPatterns\State;

class DikirimState implements OrderState
{
    public function next(): OrderState
    {
        return new SelesaiState();
    }

    public function getStatus(): string
    {
        return 'Dikirim';
    }
}