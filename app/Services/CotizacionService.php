<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class CotizacionService
{
    public function obtenerDetalleViaje(int $tarifaId): array
    {
        $base = rtrim((string) config('services.api.base_url'), '/');
   
        try {
            $respuesta = Http::acceptJson()
                ->connectTimeout(5)
                ->timeout(10)
                ->get($base.'/v1/viaje/'.$tarifaId.'/detalle');
        } catch (ConnectionException $excepcion) {
            return $this->error(503);
        }

        if (! $respuesta->successful()) {
            return $this->error($respuesta->status(), $respuesta->json('errors') ?? []);
        }

        $datos = $respuesta->json('data');
        if (! is_array($datos) || ! $this->contratoValido($datos, $tarifaId)) {
            return $this->error(503);
        }

        return ['datos' => $datos, 'mensaje' => '', 'errores' => [], 'estado' => 200];
    }

    protected function contratoValido(array $datos, int $tarifaId): bool
    {
        $decimal = ['required', 'string', 'regex:/^\d+\.\d+$/'];

        return Validator::make($datos, [
            'tarifa_id' => ['required', 'integer', 'in:'.$tarifaId],
            'programacion_id' => ['required', 'integer', 'min:1'],
            'empresa.id' => ['required', 'integer'],
            'empresa.nombre' => ['required', 'string'],
            'origen.id' => ['required', 'integer'],
            'origen.nombre' => ['required', 'string'],
            'destino.id' => ['required', 'integer'],
            'destino.nombre' => ['required', 'string'],
            'salida' => ['required', 'date', 'regex:/T.*(?:Z|[+-]\d{2}:\d{2})$/'],
            'llegada' => ['required', 'date', 'after:salida', 'regex:/T.*(?:Z|[+-]\d{2}:\d{2})$/'],
            'transporte.tipo' => ['required', 'in:autobus,carro'],
            'transporte.modelo' => ['present', 'nullable', 'string'],
            'transporte.tipo_asiento' => ['present', 'nullable', 'string'],
            'transporte.amenidades' => ['present', 'array'],
            'transporte.amenidades.*.nombre' => ['required', 'string'],
            'transporte.amenidades.*.icono' => ['present', 'nullable', 'string'],
            'cupos_disponibles' => ['required', 'integer', 'min:1'],
            'cantidad_pasajeros' => ['required', 'integer', 'in:1'],
            'precios.monto_pasajes.usd' => $decimal,
            'precios.monto_pasajes.bs' => $decimal,
            'precios.descuento_aplicado.usd' => $decimal,
            'precios.descuento_aplicado.bs' => $decimal,
            'precios.tasa_servicio.usd' => $decimal,
            'precios.tasa_servicio.bs' => $decimal,
            'precios.monto_total.usd' => $decimal,
            'precios.monto_total.bs' => $decimal,

            'tipo_cambio.id' => ['required', 'integer'],
            'tipo_cambio.valor_usd' => $decimal,
        ])->passes();
    }

    public function prepararDetalle(array $datos): array
    {
        $salida = CarbonImmutable::parse($datos['salida']);
        $llegada = CarbonImmutable::parse($datos['llegada']);
        $minutos = (int) $salida->diffInMinutes($llegada);

        return [
            'tarifa_id' => $datos['tarifa_id'],
            'empresa' => $datos['empresa']['nombre'],
            'logo_empresa' => $datos['empresa']['logo'] ?? null,
            'origen' => $datos['origen']['nombre'],
            'destino' => $datos['destino']['nombre'],
            'transporte' => $datos['transporte']['tipo'],
            'terminal_origen' => $datos['origen']['nombre'],
            'terminal_destino' => $datos['destino']['nombre'],
            'fecha_salida' => $salida->toDateString(),
            'fecha_llegada' => $llegada->toDateString(),
            'hora_salida' => $salida->format('h:i A'),
            'hora_llegada' => $llegada->format('h:i A'),
            'duracion' => intdiv($minutos, 60).'h '.($minutos % 60).'m',
            'direccion_origen' => $datos['origen']['direccion'] ?? null,
            'direccion_destino' => $datos['destino']['direccion'] ?? null,
            'coordenadas_origen' => [$datos['origen']['latitud'] ?? null, $datos['origen']['longitud'] ?? null],
            'coordenadas_destino' => [$datos['destino']['latitud'] ?? null, $datos['destino']['longitud'] ?? null],
            'icono_transporte' => $datos['transporte']['tipo'] === 'carro' ? 'directions_car' : 'directions_bus',
            'servicio' => $datos['transporte']['tipo_asiento'],
            'modelo' => $datos['transporte']['modelo'],
            'comodidades' => array_column($datos['transporte']['amenidades'], 'nombre'),
        ];
    }

    protected function error(int $estado, mixed $errores = []): array
    {
        $mensaje = match ($estado) {
            404 => 'Esta salida ya no está disponible o no existe.',
            422 => 'No podemos cotizar esta salida. Revisa su disponibilidad o intenta más tarde.',
            429 => 'Has realizado demasiadas consultas. Espera un momento antes de reintentar.',
            default => 'No pudimos consultar la cotización. Intenta nuevamente en unos momentos.',
        };

        // Traducir claves de validación a mensajes públicos; nunca mostrar errores internos.
        $publicos = [];
        if ($estado === 422 && is_array($errores)) {
            foreach (array_keys($errores) as $campo) {
                $publicos[] = match ($campo) {
                    'tarifa', 'cupo', 'cupos_disponibles' => 'No hay cupo disponible o la salida ya no está vigente.',
                    'horario', 'salida', 'fecha_salida', 'hora_salida' => 'El horario de salida ya no está disponible.',
                    'tipo_cambio' => 'El tipo de cambio no está disponible. Intenta más tarde.',
                    'tasa', 'tasa_servicio' => 'La tarifa de servicio no está disponible. Intenta más tarde.',
                    default => 'No fue posible validar esta salida.',
                };
            }
        }

        return ['datos' => [], 'mensaje' => $mensaje, 'errores' => array_values(array_unique($publicos)), 'estado' => $estado];
    }
}
