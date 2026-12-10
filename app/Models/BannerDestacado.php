<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BannerDestacado extends ModelHelper
{
    protected $table = 'banners_destacados';

    public string $disk = 'banners_destacados';

    protected $fillable = [
        'agencia_id',
        'imagen',
        'titulo_resaltado',
        'color_titulo_resaltado',
        'titulo',
        'subtitulo',
        'precio',
        'titulo_boton',
        'link',
        'programacion_paquete_id',
        'principal',
        'estatus',
    ];

    protected $hidden = ['agencia_id', 'created_at', 'updated_at'];

    protected function casts(): array
    {
        return [
            'agencia_id' => 'integer',
            'precio' => 'decimal:2',
            'programacion_paquete_id' => 'integer',
            'principal' => 'integer',
            'estatus' => 'integer',
        ];
    }

    // Solo el banner principal y activo de la agencia solicitada puede aparecer en su home.
    public function scopePrincipalDeAgencia(Builder $query, int $agenciaId): Builder
    {
        return $query->where(['agencia_id' => $agenciaId, 'principal' => 1, 'estatus' => self::ESTADO_ACTIVE]);
    }

    public function oferta(): BelongsTo
    {
        return $this->belongsTo(OfertaPublica::class, 'programacion_paquete_id');
    }
}
