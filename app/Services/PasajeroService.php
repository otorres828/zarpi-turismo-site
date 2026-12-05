<?php

namespace App\Services;

use App\Traits\TraitReserva;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class PasajeroService
{
    use TraitReserva;

    // Agrega un viajero a la reserva y devuelve el nuevo resumen calculado por el CRM.
    public function agregarViajero(int $reservaId, int $viajeroId, bool $conAsiento = true): array
    {
        if (! Auth::guard('web')->check()) {
            return $this->error(401);
        }

        try {

            $base = rtrim((string) config('services.api.base_url'), '/');

            $respuesta = Http::withToken($this->getToken())
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(10)
                ->post(
                    $base.'/v1/reservas/pasajero/'.$reservaId.'/'.$viajeroId.'/agregar',
                    ['con_asiento' => $conAsiento]
                );

        } catch (ConnectionException|\LogicException|\Tymon\JWTAuth\Exceptions\JWTException $excepcion) {
            return $this->error(503);
        }

        if ($respuesta->status() !== 200) {
            return $this->error(
                $respuesta->status(),
                $respuesta->json('errors')
            );
        }

        return [
            'estado' => 200,
            'datos' => $respuesta->json('data'),
            'mensaje' => '',
            'errores' => [],
        ];
    }

    // Remueve el pasaje indicado de la reserva y devuelve el resumen actualizado del CRM.
    public function removerViajero(int $reservaId, int $pasajeId): array
    {
        if (! Auth::guard('web')->check()) {
            return $this->error(401);
        }

        try {

            $base = rtrim((string) config('services.api.base_url'), '/');

            $respuesta = Http::withToken($this->getToken())
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(10)
                ->delete(
                    $base.'/v1/reservas/pasajero/'.$reservaId.'/'.$pasajeId.'/remover'
                );

        } catch (ConnectionException|\LogicException|\Tymon\JWTAuth\Exceptions\JWTException $excepcion) {
            return $this->error(503);
        }

        if ($respuesta->status() !== 200) {
            return $this->error(
                $respuesta->status(),
                $respuesta->json('errors')
            );
        }

        return [
            'estado' => 200,
            'datos' => $respuesta->json('data'),
            'mensaje' => '',
            'errores' => [],
        ];
    }

    private function error(int $estado, mixed $validaciones = null): array
    {
        $mensaje = match ($estado) {
            401 => 'Ha ocurrido un error. Intenta nuevamente.',
            403 => 'No tienes permiso para realizar esta operación.',
            404 => 'El pasajero o la reserva ya no están disponibles.',
            409 => 'No fue posible agregar el pasajero a la reserva.',
            422 => 'No fue posible agregar el pasajero.',
            429 => 'Has realizado demasiadas solicitudes. Espera un momento.',
            default => 'No pudimos agregar el pasajero. Intenta nuevamente.',
        };

        $errores = [];

        if ($estado === 422 && is_array($validaciones)) {
            foreach ($validaciones as $mensajes) {
                foreach ((array) $mensajes as $texto) {
                    if (is_string($texto)) {
                        $errores[] = mb_substr(
                            strip_tags($texto),
                            0,
                            500
                        );
                    }
                }
            }
        }

        return [
            'estado' => $estado,
            'datos' => [],
            'mensaje' => $mensaje,
            'errores' => array_values(array_unique($errores)),
        ];
    }
}
