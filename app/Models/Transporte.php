<?php

namespace App\Models;

use App\Traits\TraitGeneral;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transporte extends ModelHelper
{
    use TraitGeneral;

    public const AUTOBUS = 'autobus';
    public const CARRO = 'carro';

    protected $attributes = ['tipo_transporte' => self::AUTOBUS];

    protected $table = 'transportes';

    protected $fillable = [
        'empresa_id',
        'tipo_transporte',
        'placa',
        'modelo',
        'tipo_asiento',
        'total_asientos',
        'es_plantilla',
        'estatus',
    ];

    protected function casts(): array
    {
        return ['total_asientos' => 'integer', 'es_plantilla' => 'boolean', 'estatus' => 'integer'];
    }

    const TIPO_ESTANDAR = 'Estandar';
    const TIPO_EJECUTIVO = 'Ejecutivo';
    const TIPO_BUSCAMA = 'Buscama';

    const TIPO_CARRO = 'Carro';
    const TIPO_CAMIONETA = 'Camioneta';

    const ASIENTO_CARRO = [
        self::TIPO_CARRO => 'Carro',
        self::TIPO_CAMIONETA => 'Camioneta',
    ];

    const ASIENTO_BUS = [
        self::TIPO_ESTANDAR => 'Asiento estándar',
        self::TIPO_EJECUTIVO => 'Asiento ejecutivo',
        self::TIPO_BUSCAMA => 'Asiento buscama',
    ];

    const SERVICIOS = [
        'autobus' => self::ASIENTO_BUS,
        'carro' => self::ASIENTO_CARRO,
    ];

    public function empresa(): BelongsTo
    {
        return $this->belongsTo(Empresa::class, 'empresa_id');
    }

    public function programaciones(): HasMany
    {
        return $this->hasMany(Programacion::class, 'transporte_id');
    }

    public static function getTiposTransporte(): array
    {
        return [
            'todos' => ['label' => 'Todos', 'icon' => 'route'],
            'autobus' => ['label' => 'Autobús', 'icon' => 'directions_bus'],
            'carro' => ['label' => 'Carro por puesto', 'icon' => 'directions_car'],
        ];
    }

}
