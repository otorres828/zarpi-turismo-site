<?php

namespace App\Models;

class ValoracionGuia extends ModelHelper
{
    protected $table = 'valoraciones_guias';

    protected $fillable = ['usuario_agencia_id', 'puntuacion', 'sentimiento', 'comentario'];
}
