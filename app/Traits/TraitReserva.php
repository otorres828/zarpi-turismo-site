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
            ->map(fn (Viajero $viajero) => $viajero->datosDeLista())
            ->values()
            ->toArray();
    }

}
