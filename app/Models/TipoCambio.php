<?php

namespace App\Models;

class TipoCambio extends ModelHelper
{
    protected $table = 'tipos_cambios';

    public const FUENTES = ['bcv_usd' => 'BCV USD', 'bcv_eur' => 'BCV EUR', 'binance' => 'Binance'];

    public static function vigente(): ?self
    {
        return self::query()->latest('timestamp')->latest('id')->first();
    }

    public function valorPara(string $fuente): ?string
    {
        $valor = match ($fuente) {
            'bcv_usd' => $this->valor_usd,
            'bcv_eur' => $this->valor_eur,
            'binance' => $this->valor_bnb,
            default => null,
        };

        return $valor !== null && bccomp((string) $valor, '0', 2) > 0 ? (string) $valor : null;
    }
}
