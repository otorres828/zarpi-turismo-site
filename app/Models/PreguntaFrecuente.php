<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaPreguntaFrecuente::class, 'categoria_pregunta_frecuente_id');
    }

}
