<?php

namespace App\Models;

use Illuminate\Database\Query\Builder;

// Medios y datos del destino asociado a una programación.
class Destino extends ModelHelper
{
    protected $table = 'destinos';

    public static function estadosDisponibles(Builder $consulta): array
    {
        return $consulta->whereNotNull('destinos.estado')
            ->where('destinos.estado', '<>', '')
            ->distinct()
            ->orderBy('destinos.estado')
            ->pluck('destinos.estado')
            ->all();
    }
}
