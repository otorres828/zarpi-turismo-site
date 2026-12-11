<?php

namespace App\Http\Resources;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DetalleViajeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $datos = (array) $this->resource;

        $inicio = CarbonImmutable::parse($datos['salida_at'])->setTimezone('America/Caracas');
        $fin = CarbonImmutable::parse($datos['fin_at'])->setTimezone('America/Caracas');

        $destino = $datos['destino'];
        $portada = $this->imagen($destino['portada'] ?? null) ?? asset('assets/img/misc/placeholder-image.png');
        $banners = array_values(array_filter(array_map($this->imagen(...), $destino['banners'] ?? [])));
        $galeria = array_map(fn ($url) => ['imagen' => $url, 'alt' => $destino['nombre']], $banners ?: [$portada]);

        $paquetes = [];
        foreach ($datos['paquetes'] ?? [] as $paquete) {
            $dias = $paquete['dias'] ?? null;
            $noches = $paquete['noches'] ?? null;
            $duracion = isset($dias, $noches)
                ? $dias.($dias == 1 ? ' día' : ' días').' · '.$noches.($noches == 1 ? ' noche' : ' noches')
                : $inicio->diffForHumans($fin, true);

            $paquetes[$paquete['id']] = [
                ...$paquete,
                'duracion' => $duracion,
                'categoria' => $paquete['categoria'] ?? '',
                'categoria_nombre' => $paquete['categoria_nombre'] ?? 'Turismo',
                'imagen_card_url' => $this->imagen($paquete['imagen_card_url'] ?? null) ?? $portada,
                'imagen_banner_url' => $this->imagen($paquete['imagen_banner_url'] ?? null) ?? $galeria[0]['imagen'],
                'extras_json' => $paquete['extras'] ?? [],
            ];
        }

        return [
            'id' => $datos['id'],
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'] ?? null,
            'itinerario' => $datos['itinerario'] ?? null,
            'slug' => $datos['slug'] ?? null,
            'agencia_id' => $datos['agencia']['id'],
            'agencia' => $datos['agencia']['nombre'],
            'destino_id' => $destino['id'],
            'destino' => $destino['nombre'],
            'portada_destino' => $portada,
            'galeria' => $galeria,
            'fecha' => $inicio->locale('es')->isoFormat('D MMM YYYY'),
            'mes_salida' => $inicio->month,
            'salida_at' => $inicio->format('d/m/Y h:i A'),
            'fin_at' => $fin->format('d/m/Y h:i A'),
            'encuentro' => implode(' · ', array_filter([
                $datos['encuentro']['nombre'] ?? null,
                $datos['encuentro']['direccion'] ?? null,
            ])) ?: null,
            'instrucciones' => $datos['instrucciones'] ?? null,
            'habilitar_ventas' => $datos['habilitar_ventas'],
            'tipo_cambio' => $datos['tipo_cambio'] ?? 'bcv_usd',
            'cupos_disponibles' => $datos['cupos_disponibles'] ?? null,
            'paquetes' => $paquetes,
        ];
    }

    private function imagen(?string $ruta): ?string
    {
        if (! $ruta || str_starts_with($ruta, '//')) {
            return null;
        }

        if (parse_url($ruta, PHP_URL_SCHEME) !== null) {
            return in_array(parse_url($ruta, PHP_URL_SCHEME), ['http', 'https'], true) ? $ruta : null;
        }

        $origen = preg_replace('~/api/?$~', '', rtrim(config('services.api.base_url'), '/'));

        return $origen.'/'.ltrim($ruta, '/');
    }
}