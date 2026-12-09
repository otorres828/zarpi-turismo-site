<?php

namespace App\Services;

use App\Http\Resources\SalidaCollection;
use App\Models\OfertaPublica;
use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CotizacionService
{
    public function obtenerProgramaciones(): array
    {
        $filas = OfertaPublica::tarjetas()->limit(12)->get();

        return SalidaCollection::make($filas)->resolve();
    }

    public function obtenerResultados(array $filtros): array
    {
        try {
            $ofertas = OfertaPublica::tarjetas();
            $opciones = (clone $ofertas)->reorder()->distinct();

            $destinos = (clone $opciones)->select('destinos.id', 'destinos.nombre')
                ->orderBy('destinos.nombre')->get()->map(fn ($fila) => (array) $fila)->all();

            $agencias = $opciones->select('agencias.id', 'agencias.nombre')
                ->orderBy('agencias.nombre')->get()->map(fn ($fila) => (array) $fila)->all();

            OfertaPublica::filtrar($ofertas, $filtros);

            $porPagina = 6;
            $total = $ofertas->count();
            $pagina = min(max(1, (int) ($filtros['pagina'] ?? 1)), max(1, (int) ceil($total / $porPagina)));

            return $this->exito([
                'salidas' => SalidaCollection::make($ofertas->forPage($pagina, $porPagina)->get())->resolve(),
                'destinos' => $destinos,
                'agencias' => $agencias,
                'total' => $total,
                'por_pagina' => $porPagina,
                'pagina' => $pagina,
            ]);
        } catch (QueryException $e) {
            report($e);

            return $this->error(503);
        }
    }

    public function obtenerDetalleViaje(int $agenciaId, string $programacion): array
    {
        $id = Str::afterLast($programacion, '-');

        if (! ctype_digit($id)) {
            return $this->error(404);
        }

        try {
            $filas = OfertaPublica::detalle($agenciaId, $id)->get();

            if ($filas->isEmpty()) {
                return $this->error(404);
            }

            $salida = SalidaCollection::make($filas)->resolve()[0];

            if ($programacion !== (string) $salida['id'] && $programacion !== $salida['slug']) {
                return $this->error(404);
            }

            $servicios = DB::table('paquete_servicios')
                ->whereIn('paquete_id', $filas->pluck('paquete_id'))
                ->orderBy('orden')
                ->orderBy('id')
                ->get(['paquete_id', 'nombre'])
                ->groupBy('paquete_id');

            foreach ($filas as $i => $fila) {
                $salida['paquetes'][$i] += Arr::only((array) $fila, [
                    'descripcion', 'requisitos', 'recomendaciones', 'duracion_minutos',
                    'edad_minima_meses', 'edad_maxima_meses', 'permite_ninos', 'permite_infantes',
                    'permite_infante_gratis', 'edad_maxima_infante_meses', 'edad_maxima_nino_meses',
                    'edad_maxima_gratis_meses', 'max_infantes_gratis', 'condiciones_infantes',
                ]) + [
                    'politicas' => $fila->politicas ?: $fila->politicas_agencia,
                    'extras' => json_decode($fila->extras_json ?? '[]', true),
                    'servicios_incluidos' => $servicios->get($fila->paquete_id)?->pluck('nombre')->all() ?? [],
                    'minimo_reserva' => $fila->minimo_reserva ?? '0.00',
                ];
            }

            $primera = $filas->first();
            $salida['cupos_disponibles'] = max(0, $primera->capacidad_personas - $primera->retenidos);
            $salida['encuentro'] = json_decode($primera->encuentro_json ?? 'null', true);
            $salida['instrucciones'] = $primera->instrucciones;

            return $this->exito($salida);
        } catch (QueryException $e) {
            report($e);

            return $this->error(503);
        }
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
            'id' => $datos['id'],
            'nombre' => $datos['nombre'],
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
            'encuentro' => implode(' · ', array_filter([$datos['encuentro']['nombre'] ?? null, $datos['encuentro']['direccion'] ?? null])) ?: null,
            'instrucciones' => $datos['instrucciones'] ?? null,
            'cupos_disponibles' => $datos['cupos_disponibles'] ?? null,
            'paquetes' => $paquetes,
        ];
    }

    private function exito(array $datos): array
    {
        return [
            'datos' => $datos,
            'mensaje' => '',
            'errores' => [],
            'estado' => 200,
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

        return [
            'datos' => [],
            'mensaje' => $mensaje,
            'errores' => [],
            'estado' => $estado,
        ];
    }
}