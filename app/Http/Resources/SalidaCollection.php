<?php

namespace App\Http\Resources;

use App\Support\ImagenCatalogo;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Str;

class SalidaCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return $this->collection
            ->groupBy('id')
            ->map(function ($filas) {
                $primera = $filas->first();

                $banners = collect(range(2, 8))
                    ->map(fn ($i) => ImagenCatalogo::url('destinos', $primera->agencia_id, $primera->{'foto_'.$i} ?? null))
                    ->filter()
                    ->values()
                    ->all();

                $portada = ImagenCatalogo::url('destinos', $primera->agencia_id, $primera->foto_1);

                return [
                    'id' => $primera->id,
                    'slug' => (Str::slug($primera->nombre) ?: 'salida').'-'.$primera->id,
                    'nombre' => $primera->nombre,
                    'salida_at' => $primera->salida_at,
                    'fin_at' => $primera->fin_at,
                    'agencia' => [
                        'id' => $primera->agencia_id,
                        'nombre' => $primera->agencia,
                    ],
                    'destino' => [
                        'id' => $primera->destino_id,
                        'nombre' => $primera->destino,
                        'banners' => $banners,
                        'portada' => $portada,
                    ],
                    'paquetes' => $filas->map(fn ($fila) => $this->formatearPaquete($fila, $banners, $portada))->values()->all(),
                ];
            })
            ->values()
            ->all();
    }

    private function formatearPaquete(object $fila, array $banners, ?string $portada): array
    {
        $card = ImagenCatalogo::url('programaciones', $fila->agencia_id, $fila->imagen)
            ?? $banners[$portada ? 0 : 1]
            ?? $portada;

        return [
            'id' => $fila->opcion,
            'paquete_id' => $fila->paquete_id,
            'nombre' => $fila->paquete,
            'precio' => $fila->precio,
            'personas_incluidas' => $fila->personas_incluidas,
            'dias' => $fila->dias,
            'noches' => $fila->noches,
            'categoria' => $fila->categoria,
            'categoria_nombre' => $fila->categoria_nombre,
            'imagen_card_url' => $card,
            'imagen_banner_url' => ImagenCatalogo::url('programaciones', $fila->agencia_id, $fila->imagen_banner) ?? $card,
        ];
    }
}