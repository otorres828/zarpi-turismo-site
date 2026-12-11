<?php

namespace App\Services;

use App\Http\Resources\DetalleViajeResource;
use App\Http\Resources\SalidaCollection;
use App\Models\OfertaPublica;
use Illuminate\Database\QueryException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CotizacionService
{
    public function obtenerOfertas(): array
    {
        $paginador = OfertaPublica::searchStore(perPage: 12);

        return SalidaCollection::make($paginador->items())->resolve();
    }

    public function obtenerDetalleViaje(string $programacion): array
    {
        $id = Str::afterLast($programacion, '-');

        if (! ctype_digit($id)) {
            return $this->error(404);
        }

        try {
            $filas = OfertaPublica::detalle($id)->get();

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
            $salida['descripcion'] = $primera->descripcion_salida;
            $salida['itinerario'] = $primera->itinerario;
            $salida['habilitar_ventas'] = (bool) $primera->habilitar_ventas;
            $salida['tipo_cambio'] = $primera->tipo_cambio_agencia ?? 'bcv_usd';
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

        return DetalleViajeResource::make($respuesta['datos'])->resolve();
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