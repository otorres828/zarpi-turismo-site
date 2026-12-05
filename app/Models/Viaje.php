<?php

namespace App\Models;

use App\Traits\TraitGeneral;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Viaje extends ModelHelper
{
    use TraitGeneral;

    protected $table = 'viajes';

    protected $fillable = [
        'empresa_id',
        'origen_terminal_id',
        'destino_terminal_id',
        'duracion_estimada',
        'comentario',
        'estatus',
    ];

    protected function casts(): array
    {
        return ['estatus' => 'integer'];
    }

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class, 'empresa_id');
    }

    public function origenTerminal(): BelongsTo
    {
        return $this->belongsTo(Terminal::class, 'origen_terminal_id');
    }

    public function destinoTerminal(): BelongsTo
    {
        return $this->belongsTo(Terminal::class, 'destino_terminal_id');
    }

    public function programaciones(): HasMany
    {
        return $this->hasMany(Programacion::class, 'viaje_id');
    }

    public function reservas(): HasManyThrough
    {
        return $this->hasManyThrough(Reserva::class, Programacion::class, 'viaje_id', 'programacion_id');
    }

}
