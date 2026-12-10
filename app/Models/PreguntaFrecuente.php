<?php

namespace App\Models;

class PreguntaFrecuente extends ModelHelper
{
    protected $table = 'preguntas_frecuentes';

    protected $fillable = [
        'categoria_pregunta_frecuente_id',
        'pregunta',
        'slug',
        'resumen',
        'respuesta',
        'palabras_clave',
        'destacada',
        'orden',
        'estatus',
    ];

    protected function casts(): array
    {
        return [
            'categoria_pregunta_frecuente_id' => 'integer',
            'destacada' => 'boolean',
            'estatus' => 'integer',
            'orden' => 'integer',
        ];
    }
}
