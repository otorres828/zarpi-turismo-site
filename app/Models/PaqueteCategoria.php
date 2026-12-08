<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaqueteCategoria extends Model
{
    protected $table = 'paquete_categorias';

    protected $fillable = [
        'nombre',
        'icono',
        'orden',
    ];

    public static function searchHome(): array
    {
        return self::query()
            ->select(['id', 'nombre', 'icono'])
            ->orderBy('orden')
            ->get()
            ->toArray();
    }
}
