<?php

namespace App\DesignPatterns\State;

class PendingState implements OrderState
{
    public function next(): OrderState
    {
        return new DiprosesState();
    }

    public function getStatus(): string
    {
        return 'Pending';
    }
}