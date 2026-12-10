<?php

namespace App\Models;

class CategoriaPreguntaFrecuente extends ModelHelper
{
    protected $table = 'categorias_preguntas_frecuentes';

    protected $fillable = [
        'nombre',
        'slug',
        'descripcion',
        'icono',
        'imagen',
        'destacada',
        'orden',
        'estatus',
    ];

    protected function casts(): array
    {
        return [
            'destacada' => 'boolean',
            'orden' => 'integer',
            'estatus' => 'integer',
        ];
    }
}
