<?php

namespace App\Models;

use App\Traits\TraitGeneral;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Terminal extends ModelHelper
{
    use TraitGeneral;

    protected $table = 'terminales';

    protected $fillable = [
        'estado_id',
        'nombre',
        'direccion',
        'latitud',
        'longitud',
        'estatus',
    ];

    protected function casts(): array
    {
        return ['latitud' => 'decimal:7', 'longitud' => 'decimal:7', 'estatus' => 'integer'];
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class, 'estado_id');
    }

}
