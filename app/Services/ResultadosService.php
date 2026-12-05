<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Carbon\CarbonImmutable;

class ResultadosService
{
    public function obtenerResultados(string $origen, string $destino, string $fecha): array
    {
        if (! $this->consultaValida($origen, $destino, $fecha)) {
            return [];
        }

        $base = rtrim((string) config('services.api.base_url'), '/');
        $ruta = '/v1/resultados';
        try {
            $respuesta = Http::acceptJson()->connectTimeout(5)->timeout(15)->get($base.$ruta, [
                'origen' => $origen,
                'destino' => $destino,
                'fecha' => $fecha,
            ]);
        } catch (ConnectionException $excepcion) {
            throw new \RuntimeException('No pudimos consultar los viajes. Intenta nuevamente.');
        }
        if (! $respuesta->successful() || ! is_array($respuesta->json('data'))) {
            throw new \RuntimeException($respuesta->status() === 429 ? 'Espera un momento antes de reintentar.' : 'No pudimos consultar los viajes. Intenta nuevamente.');
        }
        return array_map(function (array $viaje) {
            return $this->prepararResultado($viaje);
        }, $respuesta->json('data'));
    }

    // Obtiene de cotizar los datos de la tarjeta; los valores derivados no se duplican en la API.
    public function prepararResultado(array $viaje): array
    {
        if (Validator::make($viaje, [
            'cotizar.tarifa_id' => ['required', 'integer', 'min:1'],
            'cotizar.salida' => ['required', 'date'],
            'cotizar.llegada' => ['required', 'date', 'after:cotizar.salida'],
            'cotizar.empresa.nombre' => ['required', 'string'],
            'cotizar.origen.nombre' => ['required', 'string'],
            'cotizar.destino.nombre' => ['required', 'string'],
            'cotizar.transporte.tipo' => ['required', 'in:autobus,carro'],
            'cotizar.transporte.tipo_asiento' => ['present', 'nullable', 'string'],
            'cotizar.transporte.amenidades' => ['present', 'array'],
            'cotizar.cupos_disponibles' => ['required', 'integer', 'min:0'],
            'cotizar.precios.monto_pasajes.usd' => ['required', 'numeric', 'min:0'],
            'cotizar.precios.monto_pasajes.bs' => ['required', 'numeric', 'min:0'],
        ])->fails()) {
            throw new \RuntimeException('La información del viaje no está completa. Intenta nuevamente.');
        }

        $cotizacion = $viaje['cotizar'];
        $viaje['logo'] = $viaje['logo'] ?? null;
        $viaje['servicio'] = $viaje['servicio'] ?? $cotizacion['transporte']['tipo_asiento'];
        $viaje['tipo_salida'] = $viaje['tipo_salida'] ?? 'fixed';
        $viaje['equipaje'] = $viaje['equipaje'] ?? '';
        $salida = CarbonImmutable::parse($cotizacion['salida']);
        $llegada = CarbonImmutable::parse($cotizacion['llegada']);
        $minutos = (int) $salida->diffInMinutes($llegada);

        $viaje['id'] = $cotizacion['tarifa_id'];
        $viaje['tarifa_id'] = $cotizacion['tarifa_id'];
        $viaje['url_detalle'] = route('trip', ['programacion_tramo_id' => $cotizacion['tarifa_id']]);
        $viaje['empresa'] = $cotizacion['empresa']['nombre'];
        $viaje['tipo_asiento'] = $cotizacion['transporte']['tipo_asiento'];
        $viaje['tipo_transporte'] = $cotizacion['transporte']['tipo'];
        $viaje['icono_transporte'] = $viaje['tipo_transporte'] === 'carro' ? 'directions_car' : 'directions_bus';
        $viaje['origen'] = trim(str_ireplace('Terminal de Pasajeros de', '', $cotizacion['origen']['nombre']));
        $viaje['destino'] = trim(str_ireplace('Terminal de Pasajeros de', '', $cotizacion['destino']['nombre']));
        $viaje['hora_salida'] = $salida->format('h:i A');
        $viaje['hora_llegada'] = $llegada->format('h:i A');
        $viaje['fecha_salida'] = $salida->toDateString();
        $viaje['fecha_llegada'] = $llegada->toDateString();
        $viaje['duracion'] = intdiv($minutos, 60).'h '.($minutos % 60).'m';
        $viaje['duracion_minutos'] = $minutos;
        $viaje['salida_minutos'] = $salida->hour * 60 + $salida->minute;
        $viaje['horario_salida'] = $salida->hour >= 3 && $salida->hour < 12 ? 'manana' : ($salida->hour < 18 && $salida->hour >= 12 ? 'tarde' : 'noche');
        $viaje['precio_usd'] = (float) $cotizacion['precios']['monto_pasajes']['usd'];
        $viaje['precio_formateado'] = number_format($viaje['precio_usd'], 2, '.', ',');
        $viaje['precio_bs'] = $cotizacion['precios']['monto_pasajes']['bs'];
        $viaje['asientos_disponibles'] = (int) $cotizacion['cupos_disponibles'];
        $viaje['agotado'] = $viaje['asientos_disponibles'] <= 0;
        $viaje['amenidades'] = array_values(array_unique(array_map(function (array $amenidad) {
            return match ($amenidad['icono'] ?? '') {
                'bi-wifi' => 'wifi',
                'bi-snow' => 'ac_unit',
                'bi-usb-plug' => 'usb',
                'bi-door-open' => 'wc',
                'bi-droplet' => 'water_drop',
                default => 'check_circle',
            };
        }, $cotizacion['transporte']['amenidades'])));

        return $viaje;
    }

    public function consultaValida(string $origen, string $destino, string $fecha): bool
    {
        return Validator::make([
            'origen' => $origen,
            'destino' => $destino,
            'fecha' => $fecha,
        ], [
            'origen' => ['required', 'string', 'max:255'],
            'destino' => ['required', 'string', 'max:255', 'different:origen'],
            'fecha' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
        ])->passes();
    }
}
