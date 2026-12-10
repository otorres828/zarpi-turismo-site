<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramacionPaquete extends ModelHelper
{
    public string $disk = 'programaciones';

    protected $table = 'programacion_paquetes';

    protected $fillable = [
        'programacion_id',
        'paquete_id',
        'imagen',
        'imagen_banner',
        'precio',
        'minimo_reserva',
        'habilitar_ventas',
        'estatus',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'minimo_reserva' => 'decimal:2',
            'habilitar_ventas' => 'boolean',
            'estatus' => 'integer',
        ];
    }

    public function imageAgencyId(): int
    {
        return (int) $this->paquete->agencia_id;
    }

    public function getImagenUrlAttribute(): ?string
    {
        if ($this->imagen) {
            return $this->imageUrl($this->imagen);
        }

        $destino = $this->programacion?->destino;
        $foto = $destino?->fotos[1] ?? null;

        return $foto ? $destino->imageUrl($foto) : null;
    }

    public function getImagenCardUrlAttribute(): ?string
    {
        return $this->imagen_url;
    }

    public function getImagenBannerUrlAttribute(): ?string
    {
        if ($this->imagen_banner) {
            return $this->imageUrl($this->imagen_banner);
        }

        return $this->imagen_url;
    }

    public function programacion(): BelongsTo
    {
        return $this->belongsTo(Programacion::class);
    }



    public static function listAgencia(int $agenciaId): \Illuminate\Database\Eloquent\Collection
    {
        return self::with(['paquete', 'programacion'])
            ->whereHas('paquete', function ($query) use ($agenciaId) {
                $query->where('agencia_id', $agenciaId);
            })
            ->whereHas('programacion.paquete', function ($query) use ($agenciaId) {
                $query->where('agencia_id', $agenciaId);
            })
            ->orderByDesc('programacion_id')
            ->orderBy('id')
            ->get();
    }

    public function minimoParaReservar(): string
    {
        return bcadd($this->minimo_reserva ?? '0', '0', 2);
    }

    public function contenido(): array
    {
        $contenido = $this->paquete->contenido();
        $contenido['imagen_url'] = $this->imagen_url;
        $contenido['imagen_card_url'] = $this->imagen_card_url;
        $contenido['imagen_banner_url'] = $this->imagen_banner_url;

        return $contenido;
    }

    public function contrato(): array
    {
        $contenido = array_intersect_key($this->paquete->contenido(), array_flip([
            'nombre', 'descripcion', 'duracion_minutos',
            'requisitos',
            'recomendaciones', 'politicas', 'personas_incluidas', 'permite_ninos',
            'permite_infantes', 'edad_minima_meses', 'edad_maxima_meses',
            'edad_maxima_infante_meses', 'edad_maxima_nino_meses',
            'permite_infante_gratis', 'edad_maxima_gratis_meses',
            'max_infantes_gratis', 'condiciones_infantes',
        ]));
        $contenido['servicios_incluidos'] = $this->paquete->serviciosIncluidos->pluck('nombre')->all();
        $contenido['extras'] = $this->paquete->extras_json ?? [];
        $contenido['minimo_reserva'] = $this->minimoParaReservar();

        return $contenido;
    }
}
