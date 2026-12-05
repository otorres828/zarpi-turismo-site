<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelHelper extends Model
{
    // currency
    const USD = 2;

    const ESTADO_DELETE = 0;

    const ESTADO_ACTIVE = 1;

    const ESTADO_INACTIVE = 2;

    const ESTADO_FINALIZADO = 3;

}
