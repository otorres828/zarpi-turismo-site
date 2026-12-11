<?php

namespace App\Services;

use App\Models\Reserva;
use App\Support\ActionRateLimiter;
use App\Traits\TraitReserva;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;

class ReservaService
{
    use TraitReserva;

    // Al dar click en continuar desde el detalle de la tarifa, se crea una reserva temporal.
    public function aplicar(int $tarifaId): array
    {
        if (! Auth::guard('web')->check()) {
            return $this->error(401);
        }

        $clave = 'aplicar-reserva:'.hash('sha256', Auth::guard('web')->id().'|'.session()->getId().'|'.$tarifaId);
        $bloqueo = Cache::lock($clave, 30);

        if (! $bloqueo->get()) {
            return $this->error(409);
        }

        try {
            // Una segunda pulsación no debe reiniciar una reserva recién creada.
            $confirmada = Cache::get($clave.':confirmada');
            if (is_array($confirmada) && CarbonImmutable::parse($confirmada['fecha_expiracion'])->isFuture()) {
                return ['estado' => 200, 'datos' => $confirmada, 'mensaje' => '', 'errores' => []];
            }

            $base = rtrim((string) config('services.api.base_url'), '/');
            try {
                $token = $this->getToken();
                $respuesta = Http::withToken($token)
                    ->acceptJson()
                    ->connectTimeout(5)
                    ->timeout(10)
                    ->post($base.'/v1/reservas/aplicar', [
                        'tarifa_id' => $tarifaId,
                    ]);
                    
            } catch (ConnectionException $excepcion) {
                return $this->error(503);
            } catch (\LogicException $excepcion) {
                return $this->error(503);
            } catch (\Tymon\JWTAuth\Exceptions\JWTException $excepcion) {
                return $this->error(503);
            }

            if ($respuesta->status() !== 200) {
                return $this->error($respuesta->status(), $respuesta->json('errors'));
            }

            $datos = $respuesta->json('data');

            $datos = Arr::only($datos, ['reserva_id', 'codigo_referencia', 'tarifa_id', 'programacion_id', 'estado_pago', 'fecha_expiracion', 'precios']);
            Cache::put($clave.':confirmada', $datos, 30);

            return ['estado' => 200, 'datos' => $datos, 'mensaje' => '', 'errores' => []];
        } finally {
            $bloqueo->release();
        }
    }

    // Obtiene el resumen vigente del CRM sin recalcular sus importes.
    public function obtenerResumen(int $reservaId): array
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
                ->get($base.'/v1/reservas/'.$reservaId.'/resumen');

        } catch (ConnectionException|\LogicException|\Tymon\JWTAuth\Exceptions\JWTException $excepcion) {
            return $this->error(503);
        }

        if ($respuesta->status() !== 200) {
            return $this->error($respuesta->status(), $respuesta->json('errors'));
        }

        $datos = $respuesta->json('data');

        return ['estado' => 200, 'datos' => $datos, 'mensaje' => '', 'errores' => []];
    }

    // Consulta las cuentas para pagar sin modificar la reserva.
    public function obtenerPago(int $reservaId): array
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
                ->get($base.'/v1/reservas/'.$reservaId.'/pago');
        } catch (ConnectionException|\LogicException|\Tymon\JWTAuth\Exceptions\JWTException $excepcion) {
            return $this->error(503);
        }

        if ($respuesta->status() !== 200) {
            $error = $this->error($respuesta->status(), $respuesta->json('errors'));
            if ($respuesta->status() === 404) {
                $error['mensaje'] = 'Esta reserva ya no está disponible.';
            } elseif ($respuesta->status() >= 500) {
                $error['mensaje'] = 'No pudimos cargar los datos para pagar. Intenta nuevamente.';
            }
            if ($respuesta->status() === 422 && is_string($respuesta->json('message'))) {
                $error['mensaje'] = mb_substr(strip_tags($respuesta->json('message')), 0, 500);
            }

            return $error;
        }

        return ['estado' => 200, 'datos' => $respuesta->json('data'), 'mensaje' => '', 'errores' => []];
    }

    // Reporta únicamente cuenta, fecha y referencia; el CRM determina los importes.
    public function reportarPago(int $reservaId, int $metodoPagoId, string $fechaPago, string $referenciaPago): array
    {
        if (! Auth::guard('web')->check()) {
            return $this->error(401);
        }

        $bloqueo = Cache::lock('reportar-pago:'.Auth::guard('web')->id().':'.$reservaId, 20);
        if (! $bloqueo->get()) {
            return $this->error(409);
        }

        try {
            $base = rtrim((string) config('services.api.base_url'), '/');
            $respuesta = Http::withToken($this->getToken())
                ->acceptJson()
                ->asJson()
                ->connectTimeout(5)
                ->timeout(10)
                ->post($base.'/v1/reservas/'.$reservaId.'/pago/reportar', [
                    'metodo_pago_id' => $metodoPagoId,
                    'fecha_pago' => $fechaPago,
                    'referencia_pago' => $referenciaPago,
                ]);

            if ($respuesta->status() === 200) {
                return ['estado' => 200, 'datos' => $respuesta->json('data'), 'mensaje' => '', 'errores' => [], 'reintentar_en' => 0];
            }

            $error = $this->error($respuesta->status());
            $error['reintentar_en'] = 0;

            if ($respuesta->status() === 404) {
                $error['mensaje'] = 'La reserva ya no está disponible.';
            } elseif ($respuesta->status() >= 500) {
                $error['mensaje'] = 'No pudimos recibir la confirmación del reporte. Puedes reintentar con la misma cuenta y referencia.';
            }

            if ($respuesta->status() === 422) {
                $mensaje = $respuesta->json('message');
                $error['mensaje'] = is_string($mensaje) ? mb_substr(strip_tags($mensaje), 0, 500) : 'Revisa los datos del pago.';
                foreach (['metodo_pago_id', 'fecha_pago', 'referencia_pago', 'reserva', 'pasajes', 'cupon', 'pago'] as $campo) {
                    foreach ((array) $respuesta->json('errors.'.$campo, []) as $texto) {
                        if (is_string($texto)) {
                            $error['errores'][$campo][] = mb_substr(strip_tags($texto), 0, 500);
                        }
                    }
                }
            }
            
            if ($respuesta->status() === 429) {
                $espera = $respuesta->header('Retry-After');
                if (is_string($espera) && ctype_digit($espera)) {
                    $error['reintentar_en'] = (int) $espera;
                } elseif (is_string($espera) && strtotime($espera) !== false) {
                    $error['reintentar_en'] = max(0, strtotime($espera) - time());
                }
            }

            return $error;

        } catch (ConnectionException|\LogicException|\Tymon\JWTAuth\Exceptions\JWTException $excepcion) {
            return ['estado' => 503, 'datos' => [], 'mensaje' => 'No pudimos recibir la confirmación del reporte. Reintenta con la misma cuenta y referencia.', 'errores' => [], 'reintentar_en' => 0];
        } finally {
            $bloqueo->release();
        }
    }

    // Vaciar en el CRM y descarta la confirmación temporal de esta tarifa.
    public function vaciar(int $reservaId, int $tarifaId): array
    {
        if (! Auth::guard('web')->check()) {
            return $this->error(401);
        }

        $clave = 'aplicar-reserva:'.hash('sha256', Auth::guard('web')->id().'|'.session()->getId().'|'.$tarifaId);
        $bloqueo = Cache::lock($clave, 30);
        if (! $bloqueo->get()) {
            return $this->error(409);
        }

        try {
            try {
                $base = rtrim((string) config('services.api.base_url'), '/');
                $respuesta = Http::withToken($this->getToken())
                    ->acceptJson()
                    ->connectTimeout(5)
                    ->timeout(10)
                    ->post($base.'/v1/reservas/'.$reservaId.'/vaciar');
            } catch (ConnectionException|\LogicException|\Tymon\JWTAuth\Exceptions\JWTException $excepcion) {
                return $this->error(503);
            }

            if ($respuesta->status() !== 200) {
                return $this->error($respuesta->status(), $respuesta->json('errors'));
            }

            $datos = $respuesta->json('data');
            if (! is_array($datos)  || (int) ($datos['reserva_id'] ?? 0) !== $reservaId) {
                return $this->error(503);
            }

            Cache::forget($clave.':confirmada');

            return ['estado' => 200, 'datos' => $datos, 'mensaje' => '', 'errores' => []];
        } finally {
            $bloqueo->release();
        }
    }

    // Consulta pública por localizador con el mismo contrato de respuesta que usaría la API.
    public function consultarViaje(string $codigoReferencia): array
    {
        $vacia = ['datos' => [], 'errores' => [], 'reintentar_en' => 0];
        $validador = Validator::make(['codigo_referencia' => $codigoReferencia], [
            'codigo_referencia' => ['required', 'string', 'max:255'],
        ], [
            'codigo_referencia.required' => 'Ingresa el localizador de reserva.',
            'codigo_referencia.max' => 'El localizador no puede superar los 255 caracteres.',
        ]);

        if ($validador->fails()) {
            return [
                'estado' => 422,
                'mensaje' => 'Revisa el localizador de la reserva.',
                'errores' => $validador->errors()->get('codigo_referencia'),
            ] + $vacia;
        }

        $clave = 'consulta-reserva:'.ActionRateLimiter::identity();
        if (RateLimiter::tooManyAttempts($clave, 6)) {
            return [
                'estado' => 429,
                'mensaje' => 'Has realizado demasiadas consultas. Espera un momento antes de reintentar.',
                'reintentar_en' => RateLimiter::availableIn($clave),
            ] + $vacia;
        }

        RateLimiter::hit($clave, 60);

        try {
            $reserva = Reserva::obtenerViaje($codigoReferencia);

            $datos = $this->datosResumen($reserva, ['consulta_publica' => true, 'qr' => true]);

            return ['estado' => 200, 'datos' => $datos, 'mensaje' => ''] + $vacia;
        } catch (ModelNotFoundException) {
            return [
                'estado' => 404,
                'mensaje' => 'No encontramos una reserva con ese código. Revisa el código e inténtalo de nuevo.',
            ] + $vacia;
        } catch (DecryptException | QueryException $excepcion) {
            report($excepcion);

            return ['estado' => 503, 'mensaje' => 'No pudimos consultar la reserva. Puedes reintentar.'] + $vacia;
        }
    }

    protected function error(int $estado, mixed $validaciones = null): array
    {
        if ($estado === 401) {
            $usuario = Auth::guard('web')->user();
            if ($usuario !== null) {
                Cache::forget('jwt-cliente:'.hash('sha256', $usuario->getAuthIdentifier().'|'.session()->getId()));
            }
        }

        $mensaje = match ($estado) {
            401 => 'Ha ocurrido un error. Intenta nuevamente.',
            403 => 'Tu cuenta de cliente está inactiva. Contacta con soporte.',
            404 => 'Esta opción de viaje ya no está disponible.',
            422 => 'No se pudo aplicar la reserva. Revisa las siguientes validaciones.',
            429 => 'Has realizado demasiadas solicitudes. Espera un momento antes de reintentar.',
            409 => 'La reserva se está procesando. Espera un momento.',
            default => 'No pudimos confirmar la reserva. Puedes reintentar; todavía no se ha confirmado una operación exitosa.',
        };

        $errores = [];
        if ($estado === 422 && is_array($validaciones)) {
            foreach ($validaciones as $mensajes) {
                foreach ((array) $mensajes as $texto) {
                    if (is_string($texto)) {
                        $errores[] = mb_substr(strip_tags($texto), 0, 500);
                    }
                }
            }
        }

        return ['estado' => $estado, 'datos' => [], 'mensaje' => $mensaje, 'errores' => array_values(array_unique($errores))];
    }
    
}
