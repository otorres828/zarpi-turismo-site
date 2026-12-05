<?php

namespace App\Traits;

use App\Models\Viajero;
use App\Services\JwtClienteService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

trait TraitReserva
{

    // Comprueba que el resumen recibido corresponda a esta reserva y contenga ambos importes.
    private function resumenCuponValido(array $datos, int $reservaId, int $tarifaId): bool
    {
        return (int) ($datos['reserva_id'] ?? 0) === $reservaId
            && (int) ($datos['tarifa_id'] ?? 0) === $tarifaId
            && is_array($datos['pasajeros'] ?? null)
            && \Illuminate\Support\Facades\Validator::make($datos, [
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
        /** @var \App\Models\User $usuario */
        $usuario = Auth::guard('web')->user();

        if ($usuario === null) {
            throw new \Illuminate\Auth\AuthenticationException;
        }

        return app(JwtClienteService::class)->generar($usuario);
    }

    public function formularioVacio(): array
    {
        return [
            'nombre' => '',
            'tipo' => 'adulto',
            'tipoDocumento' => 'V-',
            'documento' => '',
            'fechaNacimiento' => '',
        ];
    }

    // Obtiene los viajeros activos pertenecientes al usuario autenticado.
    public function cargarViajeros()
    {
        /** @var \App\Models\User $user */
        $user = Auth::guard('web')->user();

        return $user
            ->viajeros()
            ->where('estatus', 1)
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->get()
            ->map(function (Viajero $viajero): array {
                return [
                    'id' => $viajero->id,
                    'nombre' => $viajero->nombre,
                    'apellido' => $viajero->apellido,
                    'tipoDocumento' => $viajero->tipo_documento,
                    'documento' => $viajero->documento_identidad,
                    'fechaNacimiento' => $viajero->fecha_nacimiento?->format('Y-m-d'),
                    'tipo' => $viajero->tipo_pasajero,
                ];
            })
            ->values()
            ->toArray();
    }

}
