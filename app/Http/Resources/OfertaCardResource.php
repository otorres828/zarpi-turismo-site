<?php

namespace App\Http\Resources;

use App\Support\ImagenCatalogo;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class OfertaCardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $inicio = CarbonImmutable::parse($this->salida_at)->setTimezone('America/Caracas');
        $fin = CarbonImmutable::parse($this->fin_at)->setTimezone('America/Caracas');

        $imagenUrl = ImagenCatalogo::url('programaciones', $this->agencia_id, $this->imagen)
            ?? ImagenCatalogo::url('destinos', $this->agencia_id, $this->foto_1)
            ?? ImagenCatalogo::url('destinos', $this->agencia_id, $this->foto_2)
            ?? asset('assets/img/misc/placeholder-image.png');

        $duracion = isset($this->dias, $this->noches)
            ? $this->dias.($this->dias == 1 ? ' día' : ' días').' · '.$this->noches.($this->noches == 1 ? ' noche' : ' noches')
            : $inicio->diffForHumans($fin, true);

        return [
            'id' => $this->id,
            'slug' => (Str::slug($this->nombre) ?: 'salida').'-'.$this->id,
            'agencia_id' => $this->agencia_id,
            'agencia' => $this->agencia,
            'destino' => $this->destino,
            'nombre' => $this->nombre,
            'paquete_id' => $this->paquete_id,
            'oferta_id' => $this->opcion,
            'nombre_paquete' => $this->paquete,
            'personas' => (int) ($this->personas_incluidas ?? 1),
            'precio' => (float) $this->precio,
            'categoria_nombre' => $this->categoria_nombre ?? 'Turismo',
            'imagen_url' => $imagenUrl,
            'fecha' => $inicio->locale('es')->isoFormat('D MMM YYYY'),
            'duracion' => $duracion,
        ];
    }
}
