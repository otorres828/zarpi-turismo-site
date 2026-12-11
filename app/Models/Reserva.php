<?php

namespace App\Models;

use App\Support\TiendaAgencia;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Reserva extends ModelHelper
{
    protected $table = 'reservas';

    protected $fillable = [
        'usuario_id',
        'origen_venta',
        'usuario_empresa_id',
        'comprador_json',
        'receptor_pago',
        'programacion_id',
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
            'comentarios_auditoria' => 'array',
        ];
    }

    // Consulta de seguimiento por código y por la agencia del dominio actual.
    public static function obtenerViaje(string $codigoReferencia): self
    {
        $tienda = TiendaAgencia::id();

        return self::query()
            ->where('codigo_referencia', Str::upper(trim($codigoReferencia)))
            ->when($tienda !== null, fn ($query) => $query->where('agencia_id', $tienda))
            ->firstOrFail([
                'id', 'usuario_id', 'agencia_id', 'programacion_id', 'codigo_referencia', 'estado_pago',
                'fecha_expiracion', 'tipos_cambios_id', 'tipo_cambio', 'snapshot_json',
                'monto_paquete', 'descuento_aplicado', 'tasa_servicio', 'monto_total',
            ]);
    }

    public function getEtiquetaEstadoAttribute(): string
    {
        return self::ETIQUETAS_ESTADO[$this->estado_pago] ?? 'Estado por confirmar';
    }

    public function agencia(): BelongsTo
    {
        return $this->belongsTo(Agencia::class);
    }

    public function programacion(): BelongsTo
    {
        return $this->belongsTo(Programacion::class);
    }

    public function valoracion(): HasOne
    {
        return $this->hasOne(Valoracion::class);
    }

    public function puedeCalificarse(): bool
    {
        return $this->estado_pago === self::ESTADO_PAGO_PAGADO
            && $this->programacion?->permiteValoraciones()
            && ! $this->valoracion()->exists();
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
}
