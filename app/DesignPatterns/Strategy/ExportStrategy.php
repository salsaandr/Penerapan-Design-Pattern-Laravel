<?php

namespace App\DesignPatterns\Strategy;

interface ExportStrategy
{
    public function export(array $data);
}