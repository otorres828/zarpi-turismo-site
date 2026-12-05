<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function preguntas(): HasMany
    {
        return $this->hasMany(PreguntaFrecuente::class, 'categoria_pregunta_frecuente_id');
    }

}
