<?php

namespace App\Models;

use App\Traits\TraitGeneral;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Empresa extends ModelHelper
{
    use TraitGeneral;

    public const AGENCIA_AUTOBUS = 'agencia_autobus';
    public const CONDUCTOR_CARRO = 'conductor_carro';

    protected $attributes = ['tipo_entidad' => self::AGENCIA_AUTOBUS];

    public const CONTRATO_ELLOS_RECIBEN = 1;

    public const CONTRATO_NOSOTROS_RECIBIMOS = 2;

    protected $table = 'empresas';

    protected $fillable = [
        'nombre',
        'tipo_entidad',
        'rif',
        'telefono',
        'email',
        'politicas',
        'tipo_contrato',
        'dia_corte',
        'dia_vencimiento',
        'hora_corte',
        'hora_vencimiento',
        'bloqueada_por_cobranza_at',
        'estatus',
    ];

    protected function casts(): array
    {
        return [
            'tipo_contrato' => 'integer',
            'dia_corte' => 'integer',
            'dia_vencimiento' => 'integer',
            'bloqueada_por_cobranza_at' => 'datetime',
            'estatus' => 'integer',
        ];
    }

    public function transportes(): HasMany
    {
        return $this->hasMany(Transporte::class, 'empresa_id');
    }

    public function viajes(): HasMany
    {
        return $this->hasMany(Viaje::class, 'empresa_id');
    }

}
