<?php

namespace App\Models;

use App\Support\PersonalData;
use App\Traits\TraitGeneral;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Pasaje extends ModelHelper
{
    use TraitGeneral;

    protected $table = 'pasajes';

    protected $hidden = ['viajero_documento_hash'];

    protected $fillable = [
        'reserva_id',
        'viajero_id',
        'viajero',
        'viajero_documento_hash',
        'numero_asiento',
        'precio_base',
        'descuento',
        'subtotal',
        'tasa_servicio',
        'total',
        'servicio_json',
        'localizador',
        'abordado',
        'hora_abordaje',
    ];

    protected function casts(): array
    {
        return [
            'viajero' => 'encrypted:array',
            'viajero_id' => 'integer',
            'numero_asiento' => 'integer',
            'precio_base' => 'decimal:2',
            'descuento' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'tasa_servicio' => 'decimal:2',
            'total' => 'decimal:2',
            'servicio_json' => 'array',
            'abordado' => 'boolean',
        ];
    }

    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class, 'reserva_id');
    }

    public function qrComprobante(): ?string
    {
        if ($this->reserva?->estado_pago !== Reserva::ESTADO_PAGO_PAGADO || blank($this->localizador)) {
            return null;
        }

        $writer = new Writer(new ImageRenderer(new RendererStyle(256, 4), new SvgImageBackEnd()));

        return 'data:image/svg+xml;base64,'.base64_encode($writer->writeString($this->localizador));
    }

    public function viajeroOrigen(): BelongsTo
    {
        return $this->belongsTo(Viajero::class, 'viajero_id');
    }

    protected static function booted(): void
    {
        static::creating(function (Pasaje $pasaje) {
            $pasaje->viajero_documento_hash = PersonalData::hashDocumento(
                $pasaje->viajero['documento_identidad'] ?? null,
            );

            if (empty($pasaje->localizador)) {
                $pasaje->localizador = (string) Str::uuid();
            }
        });
    }

}
