<?php

namespace App\DesignPatterns\State;

class DiprosesState implements OrderState
{
    public function next(): OrderState
    {
        return new DikirimState();
    }

    public function getStatus(): string
    {
        return 'Diproses';
    }
}