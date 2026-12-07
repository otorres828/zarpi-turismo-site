<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class CotizacionService
{
    public function obtenerDetalleViaje(int $agenciaId, string $programacion): array
    {
        $respuesta = $this->consultar('/v1/agencias/'.$agenciaId.'/programaciones/'.rawurlencode($programacion));
        if ($respuesta['estado'] !== 200) {
            return $respuesta;
        }

        $datos = $respuesta['datos'];
        if (! $this->contratoValido($datos)) {
            return $this->error(503);
        }
        if ((int) $datos['agencia']['id'] !== $agenciaId) {
            return $this->error(404);
        }
        if ($programacion !== (string) $datos['id'] && $programacion !== ($datos['slug'] ?? null)) {
            return $this->error(503);
        }

        return $respuesta;
    }

    public function obtenerProgramaciones(array $filtros = []): array
    {
        $respuesta = $this->consultar('/v1/programaciones', $filtros);
        if ($respuesta['estado'] === 200) {
            if (! array_is_list($respuesta['datos'])) {
                return $this->error(503);
            }
            foreach ($respuesta['datos'] as $salida) {
                if (! is_array($salida) || ! $this->contratoValido($salida)) {
                    return $this->error(503);
                }
            }
        }

        return $respuesta;
    }

    public function obtenerResultados(array $filtros): array
    {
        $respuesta = $this->consultar('/v1/resultados', $filtros);
        if ($respuesta['estado'] !== 200) {
            return $respuesta;
        }

        $datos = $respuesta['datos'];
        if (Validator::make($datos, [
            'salidas' => 'present|array|list',
            'destinos' => 'present|array|list',
            'agencias' => 'present|array|list',
            'pagina' => 'required|integer|min:1',
            'por_pagina' => 'required|integer|min:1',
            'total' => 'required|integer|min:0',
        ])->fails()) {
            return $this->error(503);
        }
        foreach ($datos['salidas'] as $salida) {
            if (! is_array($salida) || ! $this->contratoValido($salida)) {
                return $this->error(503);
            }
        }

        return $respuesta;
    }

    private function consultar(string $ruta, array $parametros = []): array
    {
        $base = rtrim((string) config('services.api.base_url'), '/');
        try {
            $respuesta = Http::acceptJson()->connectTimeout(5)->timeout(10)->get($base.$ruta, $parametros);
        } catch (ConnectionException) {
            return $this->error(503);
        }

        if (! $respuesta->successful()) {
            return $this->error($respuesta->status());
        }
        $datos = $respuesta->json('data');

        return is_array($datos)
            ? ['datos' => $datos, 'mensaje' => '', 'errores' => [], 'estado' => 200]
            : $this->error(503);
    }

    private function contratoValido(array $datos): bool
    {
        return Validator::make($datos, [
            'id' => 'required|integer|min:1',
            'slug' => 'nullable|string',
            'nombre' => 'required|string',
            'agencia.id' => 'required|integer|min:1',
            'agencia.nombre' => 'required|string',
            'destino.id' => 'required|integer|min:1',
            'destino.nombre' => 'required|string',
            'destino.banners' => 'present|array|list',
            'destino.banners.*' => 'string',
            'destino.portada' => 'nullable|string',
            'salida_at' => 'required|date',
            'fin_at' => 'required|date|after:salida_at',
            'paquetes' => 'required|array|list|min:1',
            'paquetes.*.id' => 'required|integer|min:1|distinct',
            'paquetes.*.nombre' => 'required|string',
            'paquetes.*.precio' => 'required|numeric|min:0',
            'paquetes.*.personas_incluidas' => 'required|integer|min:1',
        ])->passes();
    }

    public function prepararDetallePublicado(array $respuesta): array
    {
        if ($respuesta['estado'] !== 200) {
            abort(in_array($respuesta['estado'], [404, 429], true) ? $respuesta['estado'] : 503, $respuesta['mensaje']);
        }

        return $this->prepararDetalle($respuesta['datos']);
    }

    public function prepararDetalle(array $datos): array
    {
        $inicio = CarbonImmutable::parse($datos['salida_at'])->setTimezone('America/Caracas');
        $fin = CarbonImmutable::parse($datos['fin_at'])->setTimezone('America/Caracas');
        $destino = $datos['destino'];
        $portada = $this->imagen($destino['portada'] ?? null) ?? asset('assets/img/misc/placeholder-image.png');
        $banners = array_values(array_filter(array_map($this->imagen(...), $destino['banners'])));
        $galeria = array_map(fn ($url) => ['imagen' => $url, 'alt' => $destino['nombre']], $banners ?: [$portada]);

        $paquetes = [];
        foreach ($datos['paquetes'] as $paquete) {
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
            'id' => $datos['id'], 'nombre' => $datos['nombre'], 'slug' => $datos['slug'] ?? null,
            'agencia_id' => $datos['agencia']['id'], 'agencia' => $datos['agencia']['nombre'],
            'destino_id' => $destino['id'], 'destino' => $destino['nombre'],
            'portada_destino' => $portada, 'galeria' => $galeria,
            'fecha' => $inicio->locale('es')->isoFormat('D MMM YYYY'), 'mes_salida' => $inicio->month,
            'salida_at' => $inicio->format('d/m/Y h:i A'), 'fin_at' => $fin->format('d/m/Y h:i A'),
            'encuentro' => implode(' · ', array_filter([$datos['encuentro']['nombre'] ?? null, $datos['encuentro']['direccion'] ?? null])) ?: null,
            'instrucciones' => $datos['instrucciones'] ?? null,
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

    private function error(int $estado): array
    {
        $mensaje = match ($estado) {
            404 => 'Esta programación ya no está disponible.',
            429 => 'Hay demasiadas consultas. Intenta de nuevo en un momento.',
            default => 'No pudimos consultar las programaciones. Intenta de nuevo en un momento.',
        };

        return ['datos' => [], 'mensaje' => $mensaje, 'errores' => [], 'estado' => $estado];
    }
}
