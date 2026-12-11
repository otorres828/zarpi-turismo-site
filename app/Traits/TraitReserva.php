<?php

namespace App\Traits;

use App\Exceptions\GoogleWalletException;
use App\Models\Pasaje;
use App\Models\Reserva;
use App\Models\User;
use App\Models\Viajero;
use App\Services\GoogleWalletService;
use App\Services\JwtClienteService;
use App\Support\ConversorMoneda;
use Carbon\CarbonImmutable;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

trait TraitReserva
{
    // Proyecta los importes históricos y el viaje contratado sin depender del catálogo vigente.
    public function datosResumen(Reserva $reserva, array $filters = []): array
    {
        $reserva->loadMissing('tipoCambio');

        $snapshot = $reserva->snapshot_json ?? [];
        $salida = CarbonImmutable::make(data_get($snapshot, 'programacion.salida_at'))?->setTimezone('America/Caracas');
        $fin = CarbonImmutable::make(data_get($snapshot, 'programacion.fin_at'))?->setTimezone('America/Caracas');
        $fuente = $reserva->tipo_cambio ?? 'bcv_usd';
        $cambio = $reserva->tipoCambio?->valorPara($fuente);
        $precios = [];

        foreach (['monto_paquete', 'descuento_aplicado', 'tasa_servicio', 'monto_total'] as $campo) {
            $monto = $reserva->$campo;
            $precios[$campo] = ['usd' => $monto, 'bs' => $monto === null ? null : ConversorMoneda::aBolivares($monto, $cambio)];
        }

        $pasajeros = [];
        $consultaPublica = $filters['consulta_publica'] ?? false;
        $titular = Auth::guard('web')->id();
        $puedeConsultarPasajeros = $consultaPublica
            ? in_array($reserva->estado_pago, [Reserva::ESTADO_PAGO_PENDIENTE, Reserva::ESTADO_PAGO_PAGADO], true)
            : $titular !== null && (int) $titular === (int) $reserva->usuario_id;

        if (($filters['pasajeros'] ?? $filters['qr'] ?? false) && $puedeConsultarPasajeros) {
            $reserva->loadMissing(['pasajes' => fn ($query) => $query->orderBy('id')]);
            $incluirQr = ($filters['qr'] ?? false) && $reserva->estado_pago === Reserva::ESTADO_PAGO_PAGADO;

            $erroresWallet = $incluirQr && $consultaPublica ? GoogleWalletService::erroresConfiguracion() : [];

            $pasajeros = $reserva->pasajes->map(function (Pasaje $pasaje) use ($consultaPublica, $incluirQr, $reserva, $erroresWallet): array {
                $viajero = $pasaje->viajero ?? [];
                $datos = [
                    'pasaje_id' => $pasaje->id,
                    'reserva_paquete_id' => $pasaje->reserva_paquete_id,
                    'nombre' => $viajero['nombre'] ?? null,
                    'apellido' => $viajero['apellido'] ?? null,
                    'tipo_pasajero' => $viajero['tipo_pasajero'] ?? null,
                    'documento_identidad' => $viajero['documento_identidad'] ?? null,
                    'gratuito' => (bool) $pasaje->gratuito,
                ];

                if ($incluirQr) {
                    $pasaje->setRelation('reserva', $reserva);
                    $datos['qr'] = $pasaje->qrComprobante();
                    if ($consultaPublica && $datos['qr'] !== null) {
                        if ($erroresWallet !== []) {
                            $datos['google_wallet_error'] = implode(' ', $erroresWallet);
                        } else {
                            try {
                                $datos['google_wallet'] = GoogleWalletService::generarUrl($pasaje);
                            } catch (GoogleWalletException $excepcion) {
                                $datos['google_wallet_error'] = $excepcion->getMessage();
                            } catch (Throwable $excepcion) {
                                Log::warning('Error al generar un pase de Google Wallet.', [
                                    'pasaje_id' => $pasaje->id,
                                    'tipo' => $excepcion::class,
                                    'archivo' => basename($excepcion->getFile()),
                                    'linea' => $excepcion->getLine(),
                                ]);

                                $datos['google_wallet_error'] = 'El sitio encontró un error al preparar el pase para Google Wallet.';
                            }
                        }
                    }
                    if (! $consultaPublica) {
                        $datos['localizador'] = $pasaje->localizador;
                    }
                }

                return $datos;
            })->values()->all();
        }

        return [
            'reserva_id' => $reserva->id,
            'codigo_referencia' => $reserva->codigo_referencia,
            'programacion_id' => $reserva->programacion_id,
            'estado_pago' => $reserva->estado_pago,
            'etiqueta_estado' => $reserva->etiqueta_estado,
            'fecha_expiracion' => $reserva->fecha_expiracion?->toIso8601String(),
            'agencia' => ['nombre' => data_get($snapshot, 'agencia.nombre')],
            'destino' => ['nombre' => data_get($snapshot, 'destino.nombre')],
            'programacion' => [
                'nombre' => data_get($snapshot, 'programacion.nombre') ?? 'Viaje reservado',
                'fecha_salida' => $salida?->toDateString(),
                'hora_salida' => $salida?->format('h:i A'),
                'fecha_finalizacion' => $fin?->toDateString(),
                'hora_finalizacion' => $fin?->format('h:i A'),
                'encuentro' => [
                    'nombre' => data_get($snapshot, 'programacion.encuentro.nombre'),
                    'direccion' => data_get($snapshot, 'programacion.encuentro.direccion'),
                ],
                'instrucciones' => data_get($snapshot, 'programacion.instrucciones'),
            ],
            'tipo_cambio' => ['id' => $reserva->tipos_cambios_id, 'fuente' => $fuente, 'valor_usd' => $cambio],
            'precios' => $precios,
            'paquetes_comprados' => collect($snapshot['paquetes_comprados'] ?? [])->map(
                fn (array $paquete) => Arr::only($paquete, ['programacion_paquete_id', 'nombre', 'cantidad', 'personas_incluidas', 'precios'])
            )->values()->all(),
            'pasajeros' => $pasajeros,
        ];
    }

    // Comprueba que el resumen recibido corresponda a esta reserva y contenga ambos importes.
    private function resumenCuponValido(array $datos, int $reservaId, int $tarifaId): bool
    {
        return (int) ($datos['reserva_id'] ?? 0) === $reservaId
            && (int) ($datos['tarifa_id'] ?? 0) === $tarifaId
            && is_array($datos['pasajeros'] ?? null)
            && Validator::make($datos, [
                'precios.monto_pasajes.usd' => ['required', 'numeric'],
                'precios.monto_pasajes.bs' => ['required', 'numeric'],
                'precios.descuento_aplicado.usd' => ['required', 'numeric'],
                'precios.descuento_aplicado.bs' => ['required', 'numeric'],
                'precios.tasa_servicio.usd' => ['required', 'numeric'],
                'precios.tasa_servicio.bs' => ['required', 'numeric'],
                'precios.monto_total.usd' => ['required', 'numeric'],
                'precios.monto_total.bs' => ['required', 'numeric'],
            ])->passes();
    }

    public function getToken(): string
    {
        /** @var User $usuario */
        $usuario = Auth::guard('web')->user();

        if ($usuario === null) {
            throw new AuthenticationException;
        }

        return app(JwtClienteService::class)->generar($usuario);
    }

    // Obtiene los viajeros activos del usuario, limitados al origen de la tienda actual.
    public function cargarViajeros()
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();

        return $user
            ->viajeros()
            ->deTienda()
            ->where('estatus', 1)
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->get()
            ->map(fn (Viajero $viajero) => $viajero->datosDeLista())
            ->values()
            ->toArray();
    }
}
