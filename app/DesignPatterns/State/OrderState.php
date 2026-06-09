<?php

namespace App\DesignPatterns\State;

interface OrderState
{
    public function next(): OrderState;

    public function getStatus(): string;
}