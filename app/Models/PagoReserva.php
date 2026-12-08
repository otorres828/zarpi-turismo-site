<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\TraitGeneral;

class PagoReserva extends ModelHelper
{
    use TraitGeneral;
    public const TIPO_PAGO_TRANSFERENCIA = 1;

    public const TIPO_PAGO_EFECTIVO = 2;

    public const TIPO_PAGO_MOVIL = 3;

    public const TIPO_PAGO_TARJETA = 4;

    public const TIPO_PAGO_BINANCE = 5;

    public const TIPO_PAGO_ZELLE = 6;

    public const NAME_TIPO_PAGO = [
        self::TIPO_PAGO_TRANSFERENCIA => 'Transferencia',
        self::TIPO_PAGO_EFECTIVO => 'Efectivo',
        self::TIPO_PAGO_MOVIL => 'Pago Móvil',
        self::TIPO_PAGO_TARJETA => 'Tarjeta',
        self::TIPO_PAGO_BINANCE => 'Binance',
        self::TIPO_PAGO_ZELLE => 'Zelle',
    ];

    protected $table = 'pagos_reservas';

    protected $fillable = [
        'tipo_pago',
        'monto_recibido',
        'reserva_id',
        'total',
        'tasa_servicio',
        'metodo_pago',
        'referencia_pago',
        'fecha_pago',
        'comprobante',
        'revision_usuario_empresa_id',
        'fecha_revision',
        'motivo_rechazo',
    ];

    protected function casts(): array
    {
        return [
            'tipo_pago' => 'integer',
            'monto_recibido' => 'decimal:2',
            'total' => 'decimal:2',
            'tasa_servicio' => 'decimal:2',
            'metodo_pago' => 'integer',
            'fecha_pago' => 'datetime',
            'fecha_revision' => 'datetime',
        ];
    }

    public function tipoCambio(): BelongsTo
    {
        return $this->belongsTo(TipoCambio::class, 'tipos_cambios_id');
    }

    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class, 'reserva_id');
    }

}
