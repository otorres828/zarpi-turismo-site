<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Valoracion extends ModelHelper
{
    public const MAX_CARACTERES_COMENTARIO = 100;

    protected $table = 'valoraciones';

    protected $fillable = ['programacion_id', 'reserva_id', 'usuario_id', 'puntuacion', 'comentario_general', 'incomodidades', 'mejoras'];

    public function guias(): HasMany
    {
        return $this->hasMany(ValoracionGuia::class);
    }

    protected function casts(): array
    {
        return ['puntuacion' => 'integer'];
    }
}
