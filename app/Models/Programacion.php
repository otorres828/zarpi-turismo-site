<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Programacion extends ModelHelper
{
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
        return ['asientos_totales' => 'integer', 'estatus' => 'integer', 'habilitar_comentarios' => 'boolean'];
    }

    public function destino(): BelongsTo
    {
        return $this->belongsTo(Destino::class);
    }

    public function guias(): BelongsToMany
    {
        return $this->belongsToMany(UsuarioAgencia::class, 'programacion_guias', 'programacion_id', 'usuario_agencia_id');
    }

    public function permiteValoraciones(): bool
    {
        return $this->estatus === self::ESTADO_FINALIZADO && $this->habilitar_comentarios;
    }
}
