<?php

namespace App\Models;

class Estado extends ModelHelper
{
    protected $table = 'estados';

    protected $fillable = [
        'nombre',
    ];
}
