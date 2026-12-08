<?php

namespace App\Models;

use App\Traits\TraitGeneral;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Estado extends ModelHelper
{
    use TraitGeneral;

    protected $table = 'estados';

    protected $fillable = [
        'nombre',
    ];

    protected function casts(): array
    {
        return [];
    }

}
