<?php

namespace App\DesignPatterns\Strategy;

class ExportContext
{
    private ExportStrategy $strategy;

    public function setStrategy(ExportStrategy $strategy)
    {
        $this->strategy = $strategy;
    }

    public function export(array $data)
    {
        return $this->strategy->export($data);
    }
}