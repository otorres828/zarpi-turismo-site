<?php

namespace App\Models;

use App\Support\PersonalData;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Viajero extends ModelHelper
{
    public const DOCUMENTO_CEDULA = 1;

    public const DOCUMENTO_DNI_EXTERIOR = 2;

    public const DOCUMENTO_PASAPORTE = 3;

    public const DOCUMENTO_OTRO_DOCUMENTO = 4;

    protected $table = 'viajeros';

    protected $hidden = ['documento_identidad_hash'];

    protected $fillable = [
        'usuario_id',
        'nombre',
        'apellido',
        'tipo_documento',
        'documento_identidad',
        'documento_identidad_hash',
        'fecha_nacimiento',
        'tipo_pasajero',
        'estatus',
    ];

    protected function casts(): array
    {
        return [
            'tipo_documento' => 'integer',
            'documento_identidad' => 'encrypted',
            'fecha_nacimiento' => 'date',
            'estatus' => 'integer',
        ];
    }

    public function datosDeLista(): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'tipoDocumento' => $this->tipo_documento,
            'documento' => $this->documento_identidad,
            'fechaNacimiento' => $this->fecha_nacimiento?->format('Y-m-d'),
            'tipo' => $this->tipo_pasajero,
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function pasajes(): HasMany
    {
        return $this->hasMany(Pasaje::class, 'viajero_id');
    }

    protected static function booted(): void
    {
        static::saving(function (Viajero $viajero) {
            if ($viajero->isDirty('documento_identidad')) {
                $viajero->documento_identidad_hash = PersonalData::hashDocumento($viajero->documento_identidad);
            }
        });
    }
}
