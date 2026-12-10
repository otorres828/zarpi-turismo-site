<?php

namespace App\Models;

class Programacion extends ModelHelper
{
    public const ESTADO_ELIMINADO = 0;

    public const ESTADO_PROGRAMADO = 1;

    public const ESTADO_INACTIVO = 2;

    public const ESTADO_FINALIZADO = 3;

    protected $table = 'programaciones';

    protected $fillable = [
        'viaje_id',
        'transporte_id',
        'asientos_totales',
        'estatus',
    ];

    protected function casts(): array
    {
        return ['asientos_totales' => 'integer', 'estatus' => 'integer'];
    }
}
