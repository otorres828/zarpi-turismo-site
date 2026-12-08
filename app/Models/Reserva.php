<?php

namespace App\Models;

use App\Traits\TraitGeneral;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Auth;

class Reserva extends ModelHelper
{
    use TraitGeneral;

    protected $table = 'reservas';

    protected $fillable = [
        'usuario_id',
        'origen_venta',
        'usuario_empresa_id',
        'comprador_json',
        'receptor_pago',
        'programacion_id',
        'origen_terminal_id',
        'destino_terminal_id',
        'programacion_tramo_precio_id',
        'cupon_id',
        'reprogramacion_id',
        'tipos_cambios_id',
        'codigo_referencia',
        'monto_pasajes',
        'descuento_aplicado',
        'exoneracion_tasa_json',
        'tasa_servicio',
        'monto_total',
        'estado_pago',
        'fecha_compra',
        'fecha_pago',
        'fecha_expiracion',
        'comentarios_auditoria',
    ];

    public const ORIGEN_TAQUILLA = 'taquilla';

    public const ORIGEN_WEB = 'web';

    const ESTADO_PAGO_NUEVO = 1;

    const ESTADO_PAGO_PAGADO = 2;

    const ESTADO_PAGO_PENDIENTE = 3;

    const ESTADO_PAGO_CANCELADO = 4;

    const ESTADO_PAGO_REPROGRAMADO = 5; // RESERVA CANCELADA POR REPROGRAMACION

    const ESTADO_PAGO_REEMBOLSADO = 6;

    const ESTADO_PAGO_FALLIDO = 7;

    public const ETIQUETAS_ESTADO = [
        self::ESTADO_PAGO_NUEVO => 'Nueva',
        self::ESTADO_PAGO_PAGADO => 'Pagada',
        self::ESTADO_PAGO_PENDIENTE => 'Pendiente',
        self::ESTADO_PAGO_CANCELADO => 'Cancelada',
        self::ESTADO_PAGO_REPROGRAMADO => 'Reprogramada',
        self::ESTADO_PAGO_REEMBOLSADO => 'Reembolsada',
        self::ESTADO_PAGO_FALLIDO => 'Pago fallido',
    ];

    protected function casts(): array
    {
        return [
            'comprador_json' => 'encrypted:array', 
            'usuario_empresa_id' => 'integer', 
            'reprogramacion_id' => 'integer', 
            'estado_pago' => 'integer', 
            'monto_pasajes' => 'decimal:2', 
            'descuento_aplicado' => 'decimal:2', 
            'exoneracion_tasa_json' => 'array', 
            'tasa_servicio' => 'decimal:2', 
            'monto_total' => 'decimal:2', 
            'fecha_compra' => 'datetime', 
            'fecha_pago' => 'datetime',
            'fecha_pagado' => 'datetime',
            'snapshot_json' => 'array',
            'fecha_expiracion' => 'datetime', 
            'comentarios_auditoria' => 'array'
        ];
    }

    public function getEtiquetaEstadoAttribute(): string
    {
        return self::ETIQUETAS_ESTADO[$this->estado_pago] ?? 'Estado por confirmar';
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function programacion(): BelongsTo
    {
        return $this->belongsTo(Programacion::class, 'programacion_id');
    }

    public function origenTerminal(): BelongsTo
    {
        return $this->belongsTo(Terminal::class, 'origen_terminal_id');
    }

    public function destinoTerminal(): BelongsTo
    {
        return $this->belongsTo(Terminal::class, 'destino_terminal_id');
    }

    public function tramoPrecio(): BelongsTo
    {
        return $this->belongsTo(ProgramacionTramoPrecio::class, 'programacion_tramo_precio_id');
    }

    public function reservaOriginal(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reprogramacion_id');
    }

    public function reservasReprogramadas(): HasMany
    {
        return $this->hasMany(self::class, 'reprogramacion_id');
    }

    public function unidadesCompradas(): HasMany
    {
        return $this->hasMany(ReservaPaquete::class, 'reserva_id')->orderBy('numero');
    }

    public function tipoCambio(): BelongsTo
    {
        return $this->belongsTo(TipoCambio::class, 'tipos_cambios_id');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(PagoReserva::class, 'reserva_id');
    }
    
    public function pasajes(): HasMany
    {
        return $this->hasMany(Pasaje::class, 'reserva_id')->chaperone('reserva');
    }

    public function reprogramado(): HasOne
    {
        return $this->hasOne(self::class, 'reprogramacion_id');
    }
    
    public function pago(): HasOne
    {
        return $this->hasOne(PagoReserva::class, 'reserva_id');
    }

    // Busca la reserva del tramo indicado que pertenece al usuario autenticado.
    public static function searchReserva(int $programacion_tramo_id, int $reserva_id): self
    {
        abort_unless(Auth::check(), 403);

        return self::where('programacion_tramo_precio_id', $programacion_tramo_id)
            ->where('id', $reserva_id)
            ->where('usuario_id', Auth::user()->id)
            ->firstOrFail();
    }

}
