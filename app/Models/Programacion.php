<?php

namespace App\Models;

use App\Traits\TraitGeneral;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Programacion extends ModelHelper
{
    use TraitGeneral;

    public const ESTADO_ELIMINADO = 0;

    public const ESTADO_PROGRAMADO = 1;

    public const ESTADO_INACTIVO = 2;

    public const ESTADO_FINALIZADO = 3;

    protected $table = 'programaciones';

    protected $fillable = [
        'viaje_id',
        'transporte_id',
        'asientos_totales',
        'estatus',
    ];

    protected function casts(): array
    {
        return ['asientos_totales' => 'integer', 'estatus' => 'integer'];
    }

    public function viaje(): BelongsTo
    {
        return $this->belongsTo(Viaje::class, 'viaje_id');
    }

    public function transporte(): BelongsTo
    {
        return $this->belongsTo(Transporte::class, 'transporte_id');
    }

    public function tramoPrecios(): HasMany
    {
        return $this->hasMany(ProgramacionTramoPrecio::class, 'programacion_id');
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class, 'programacion_id');
    }

    public function pasajes(): HasManyThrough
    {
        return $this->hasManyThrough(Pasaje::class, Reserva::class, 'programacion_id', 'reserva_id');
    }

    public function origenTramo(): HasOne
    {
        return $this->hasOne(ProgramacionTramoPrecio::class, 'programacion_id', 'id')
            ->whereNotNull('fecha_salida')
            ->whereNotNull('hora_salida')
            ->orderBy('fecha_salida')
            ->orderBy('hora_salida')
            ->orderBy('id');
    }

    public function destinoTramo(): HasOne
    {
        return $this->hasOne(ProgramacionTramoPrecio::class, 'programacion_id', 'id')
            ->whereNotNull('fecha_llegada')
            ->whereNotNull('hora_llegada')
            ->orderByDesc('fecha_llegada')
            ->orderByDesc('hora_llegada')
            ->orderByDesc('id');
    }

}
