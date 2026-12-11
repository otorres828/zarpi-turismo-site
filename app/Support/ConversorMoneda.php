<?php

namespace App\Support;

class ConversorMoneda
{
    public static function aBolivares(string|int|float $montoUsd, ?string $tasa): ?string
    {
        return $tasa === null ? null : bcmul((string) $montoUsd, $tasa, 2);
    }
}
