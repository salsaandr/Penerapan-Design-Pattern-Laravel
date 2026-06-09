<?php

namespace App\DesignPatterns\State;

class Order
{
    protected OrderState $state;

    public function __construct(OrderState $state)
    {
        $this->state = $state;
    }

    public function nextState(): void
    {
        $this->state = $this->state->next();
    }

    public function getStatus(): string
    {
        return $this->state->getStatus();
    }

    public function getState(): OrderState
    {
        return $this->state;
    }
}