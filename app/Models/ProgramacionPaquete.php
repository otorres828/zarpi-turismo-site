<?php

namespace App\Models;

class ProgramacionPaquete extends ModelHelper
{
    public string $disk = 'programaciones';

    protected $table = 'programacion_paquetes';

    protected $fillable = [
        'programacion_id',
        'paquete_id',
        'imagen',
        'imagen_banner',
        'precio',
        'minimo_reserva',
        'habilitar_ventas',
        'estatus',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'minimo_reserva' => 'decimal:2',
            'habilitar_ventas' => 'boolean',
            'estatus' => 'integer',
        ];
    }
}
