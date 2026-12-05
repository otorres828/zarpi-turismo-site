<?php

namespace App\Services;

use App\Traits\TraitReserva;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CuponService
{
    use TraitReserva;

    // Aplica el código en el CRM y devuelve su resumen, sin calcular precios en el sitio.
    public function aplicar(int $reservaId, string $codigo): array
    {
        return $this->enviar($reservaId, $codigo);
    }

    // Remueve el cupón; el DELETE no envía cuerpo ni parámetros de consulta.
    public function remover(int $reservaId): array
    {
        return $this->enviar($reservaId, null);
    }

    // Comparte autenticación y bloqueo entre aplicar y remover para evitar operaciones simultáneas.
    private function enviar(int $reservaId, ?string $codigo): array
    {
        if (! Auth::guard('web')->check()) {
            return $this->error(401);
        }

        $bloqueo = Cache::lock('cupon-reserva:'.Auth::guard('web')->id().':'.$reservaId, 20);
        if (! $bloqueo->get()) {
            return $this->error(409);
        }

        try {
            $base = rtrim((string) config('services.api.base_url'), '/');
            $cliente = Http::withToken($this->getToken())
                ->acceptJson()
                ->connectTimeout(5)
                ->timeout(10);
            $respuesta = $codigo === null
                ? $cliente->delete($base.'/v1/reservas/'.$reservaId.'/cupon/remover')
                : $cliente->post($base.'/v1/reservas/'.$reservaId.'/cupon/aplicar', ['codigo' => $codigo]);
            if ($respuesta->status() !== 200) {
                return $this->error($respuesta->status(), $respuesta->json('errors'), $codigo === null ? $respuesta->json('message') : null);
            }

            if (! is_array($respuesta->json('data'))) {
                return $this->error(503);
            }

            return [
                'estado' => 200,
                'datos' => $respuesta->json('data'),
                'mensaje' => '',
                'errores' => [],
            ];
        } catch (ConnectionException|\LogicException|\Tymon\JWTAuth\Exceptions\JWTException $excepcion) {
            return $this->error(503);
        } finally {
            $bloqueo->release();
        }
    }

    private function error(int $estado, mixed $validaciones = null, mixed $mensajeApi = null): array
    {
        $mensaje = match ($estado) {
            401 => 'Ha ocurrido un error. Intenta nuevamente.',
            403 => 'No tienes permiso para realizar esta operación.',
            404 => 'La reserva ya no está disponible.',
            409 => 'Ya se está procesando el cupón. Espera un momento.',
            422 => 'No fue posible actualizar el cupón.',
            429 => 'Has realizado demasiadas solicitudes. Espera un momento.',
            default => 'No pudimos actualizar el cupón. Intenta nuevamente.',
        };
        $errores = [];
        if ($estado === 422 && is_array($validaciones)) {
            foreach (['codigo', 'cupon', 'reserva'] as $campo) {
                foreach ((array) ($validaciones[$campo] ?? []) as $texto) {
                    if (is_string($texto)) {
                        $errores[] = mb_substr(strip_tags($texto), 0, 500);
                    }
                }
            }
        }

        if ($estado === 422 && $errores === [] && is_string($mensajeApi) && trim($mensajeApi) !== '') {
            $errores[] = mb_substr(strip_tags($mensajeApi), 0, 500);
        }
        return [
            'estado' => $estado,
            'datos' => [],
            'mensaje' => $mensaje,
            'errores' => array_values(array_unique($errores)),
        ];
    }
}
