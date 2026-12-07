<?php

namespace App\Services;

use App\Models\OfertaPublica;
use App\Support\ImagenCatalogo;
use Carbon\CarbonImmutable;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CotizacionService
{
    private function tarjetas(): Builder
    {
        return OfertaPublica::publicadas()->select([
            'salida.id', 'salida.nombre', 'salida.salida_at', 'salida.fin_at',
            'destinos.id as destino_id', 'destinos.nombre as destino', 'destinos.foto_1', 'destinos.foto_2',
            'destinos.foto_3', 'destinos.foto_4', 'destinos.foto_5', 'destinos.foto_6', 'destinos.foto_7', 'destinos.foto_8',
            'agencias.id as agencia_id', 'agencias.nombre as agencia',
            'oferta.id as opcion', 'oferta.precio', 'oferta.imagen', 'oferta.imagen_banner',
            'paquetes.id as paquete_id', 'paquetes.nombre as paquete', 'paquetes.personas_incluidas', 'paquetes.dias', 'paquetes.noches',
            'categoria.slug as categoria', 'categoria.nombre as categoria_nombre',
        ])->orderBy('salida.salida_at')->orderBy('salida.id')->orderBy('oferta.id');
    }

    public function obtenerProgramaciones(): array
    {
        try {
            return $this->exito($this->salidas($this->tarjetas()->limit(12)->get()));
        } catch (QueryException $e) {
            report($e);
            return $this->error(503);
        }
    }

    public function obtenerResultados(array $filtros): array
    {
        try {
            $ofertas = $this->tarjetas();
            $opciones = (clone $ofertas)->reorder()->distinct();
            $destinos = (clone $opciones)->select('destinos.id', 'destinos.nombre')->orderBy('destinos.nombre')->get()->map(fn ($fila) => (array) $fila)->all();
            $agencias = $opciones->select('agencias.id', 'agencias.nombre')->orderBy('agencias.nombre')->get()->map(fn ($fila) => (array) $fila)->all();
            $this->filtrar($ofertas, $filtros);
            $porPagina = 6;
            $total = $ofertas->count();
            $pagina = min(max(1, (int) ($filtros['pagina'] ?? 1)), max(1, (int) ceil($total / $porPagina)));

            return $this->exito([
                'salidas' => $this->salidas($ofertas->forPage($pagina, $porPagina)->get()),
                'destinos' => $destinos, 'agencias' => $agencias,
                'total' => $total, 'por_pagina' => $porPagina, 'pagina' => $pagina,
            ]);
        } catch (QueryException $e) {
            report($e);
            return $this->error(503);
        }
    }

    private function filtrar(Builder $ofertas, array $filtros): void
    {
        if (! empty($filtros['destino'])) {
            $ofertas->whereIn('destinos.id', $filtros['destino']);
        }
        if (! empty($filtros['agencia'])) {
            $ofertas->whereIn('agencias.id', $filtros['agencia']);
        }
        if (! empty($filtros['categoriasSeleccionadas'])) {
            $ofertas->whereIn('categoria.slug', $filtros['categoriasSeleccionadas']);
        }
        if (isset($filtros['precioHasta'])) {
            $ofertas->where('oferta.precio', '<=', $filtros['precioHasta']);
        }
        if (isset($filtros['mes'])) {
            $ofertas->whereMonth('salida.salida_at', $filtros['mes']);
        }
        if (isset($filtros['busqueda'])) {
            $texto = '%'.strtr($filtros['busqueda'], ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
            $ofertas->where(function ($query) use ($texto) {
                foreach (['salida.nombre', 'paquetes.nombre', 'destinos.nombre', 'agencias.nombre'] as $campo) {
                    $query->orWhereRaw("$campo LIKE ? ESCAPE '!'", [$texto]);
                }
            });
        }
    }

    public function obtenerDetalleViaje(int $agenciaId, string $programacion): array
    {
        $id = Str::afterLast($programacion, '-');

        if (! ctype_digit($id)) {
            return $this->error(404);
        }

        try {
            $consulta = $this->tarjetas()->where('salida.id', $id)->where('agencias.id', $agenciaId)
                ->addSelect(['salida.capacidad_personas', 'salida.encuentro_json', 'salida.instrucciones',
                    'oferta.minimo_reserva', 'agencias.politicas as politicas_agencia',
                    'paquetes.descripcion', 'paquetes.requisitos', 'paquetes.recomendaciones', 'paquetes.politicas',
                    'paquetes.edad_minima_meses', 'paquetes.edad_maxima_meses', 'paquetes.permite_ninos',
                    'paquetes.permite_infantes', 'paquetes.permite_infante_gratis', 'paquetes.edad_maxima_infante_meses',
                    'paquetes.edad_maxima_nino_meses', 'paquetes.edad_maxima_gratis_meses', 'paquetes.max_infantes_gratis',
                    'paquetes.condiciones_infantes', 'paquetes.extras_json', 'paquetes.duracion_minutos',
                ])->selectSub(OfertaPublica::cuposRetenidos(), 'retenidos');

            $filas = $consulta->get();

            if ($filas->isEmpty()) {
                return $this->error(404);
            }

            $salida = $this->salidas($filas)[0];

            if ($programacion !== (string) $salida['id'] && $programacion !== $salida['slug']) {
                return $this->error(404);
            }

            $servicios = DB::connection(config('catalogo.conexion'))->table('paquete_servicios')
                ->whereIn('paquete_id', $filas->pluck('paquete_id'))->orderBy('orden')->orderBy('id')
                ->get(['paquete_id', 'nombre'])->groupBy('paquete_id');

            foreach ($filas as $i => $fila) {

                $salida['paquetes'][$i] += Arr::only((array) $fila, [
                    'descripcion', 'requisitos', 'recomendaciones', 'duracion_minutos', 'edad_minima_meses', 'edad_maxima_meses',
                    'permite_ninos', 'permite_infantes', 'permite_infante_gratis', 'edad_maxima_infante_meses',
                    'edad_maxima_nino_meses', 'edad_maxima_gratis_meses', 'max_infantes_gratis', 'condiciones_infantes',
                ]) + [
                    'politicas' => $fila->politicas ?: $fila->politicas_agencia,
                    'extras' => json_decode($fila->extras_json ?? '[]', true),
                    'servicios_incluidos' => $servicios->get($fila->paquete_id)?->pluck('nombre')->all() ?? [],
                    'minimo_reserva' => $fila->minimo_reserva ?? '0.00',
                ];

            }

            $fila = $filas->first();
            $salida['cupos_disponibles'] = max(0, $fila->capacidad_personas - $fila->retenidos);
            $salida['encuentro'] = json_decode($fila->encuentro_json ?? 'null', true);
            $salida['instrucciones'] = $fila->instrucciones;

            return $this->exito($salida);
            
        } catch (QueryException $e) {
            report($e);
            return $this->error(503);
        }
    }

    private function salidas(iterable $filas): array
    {
        $salidas = [];
        foreach ($filas as $fila) {
            if (! isset($salidas[$fila->id])) {
                $banners = [];
                for ($i = 2; $i <= 8; $i++) {
                    if ($url = ImagenCatalogo::url('destinos', $fila->agencia_id, $fila->{'foto_'.$i} ?? null)) {
                        $banners[] = $url;
                    }
                }
                $salidas[$fila->id] = [
                    'id' => $fila->id, 'slug' => (Str::slug($fila->nombre) ?: 'salida').'-'.$fila->id, 'nombre' => $fila->nombre,
                    'salida_at' => $fila->salida_at, 'fin_at' => $fila->fin_at,
                    'agencia' => ['id' => $fila->agencia_id, 'nombre' => $fila->agencia],
                    'destino' => ['id' => $fila->destino_id, 'nombre' => $fila->destino, 'banners' => $banners,
                        'portada' => ImagenCatalogo::url('destinos', $fila->agencia_id, $fila->foto_1)],
                    'paquetes' => [],
                ];
            }
            $destino = $salidas[$fila->id]['destino'];
            $card = ImagenCatalogo::url('programaciones', $fila->agencia_id, $fila->imagen)
                ?? $destino['banners'][$destino['portada'] ? 0 : 1] ?? $destino['portada'];
            $salidas[$fila->id]['paquetes'][] = [
                'id' => $fila->opcion, 'paquete_id' => $fila->paquete_id, 'nombre' => $fila->paquete, 'precio' => $fila->precio,
                'personas_incluidas' => $fila->personas_incluidas, 'dias' => $fila->dias, 'noches' => $fila->noches,
                'categoria' => $fila->categoria, 'categoria_nombre' => $fila->categoria_nombre,
                'imagen_card_url' => $card, 'imagen_banner_url' => ImagenCatalogo::url('programaciones', $fila->agencia_id, $fila->imagen_banner) ?? $card,
            ];
        }

        return array_values($salidas);
    }

    private function exito(array $datos): array
    {
        return ['datos' => $datos, 'mensaje' => '', 'errores' => [], 'estado' => 200];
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
