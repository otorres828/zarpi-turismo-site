<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\ReservaService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PagoReservaServiceTest extends TestCase
{
    public function test_reporte_transmite_campos_exactos_y_preserva_errores_y_retry_after(): void
    {
        config(['services.api.base_url' => 'https://cms.test/api', 'jwt.secret' => str_repeat('k', 32)]);
        $usuario = new User;
        $usuario->forceFill(['id' => 1]);
        $this->actingAs($usuario, 'web');
        Http::preventStrayRequests();
        Http::fakeSequence()
            ->push(['data' => ['reserva_id' => 81, 'estado_pago' => 3, 'codigo_referencia' => 'WEB-TEST']], 200)
            ->push(['data' => ['reserva_id' => 81, 'estado_pago' => 3, 'codigo_referencia' => 'WEB-TEST']], 200)
            ->push(['message' => 'Referencia registrada.', 'errors' => ['referencia_pago' => ['Referencia registrada.'], 'pago' => ['Revisa el pago.']]], 422)
            ->push([], 429, ['Retry-After' => '45'])
            ->push([], 429, ['Retry-After' => gmdate('D, d M Y H:i:s', time() + 120).' GMT'])
            ->push([], 401)->push([], 403)->push([], 404)->push([], 500);

        $servicio = app(ReservaService::class);
        $this->assertSame(3, $servicio->reportarPago(81, 12, '2026-10-15', '001234567890')['datos']['estado_pago']);
        $this->assertSame(200, $servicio->reportarPago(81, 12, '2026-10-15', '001234567890')['estado']);
        $error = $servicio->reportarPago(81, 12, '2026-10-15', '001234567890');
        $this->assertSame('Referencia registrada.', $error['mensaje']);
        $this->assertSame(['Referencia registrada.'], $error['errores']['referencia_pago']);
        $this->assertSame(45, $servicio->reportarPago(81, 12, '2026-10-15', '001234567890')['reintentar_en']);
        $this->assertGreaterThanOrEqual(110, $servicio->reportarPago(81, 12, '2026-10-15', '001234567890')['reintentar_en']);
        foreach ([401, 403, 404, 500] as $estado) {
            $this->assertSame($estado, $servicio->reportarPago(81, 12, '2026-10-15', '001234567890')['estado']);
            $this->assertTrue(auth('web')->check());
        }
        Http::assertSentCount(9);
        Http::assertSent(function ($peticion) {
            return $peticion->method() === 'POST'
                && $peticion->url() === 'https://cms.test/api/v1/reservas/81/pago/reportar'
                && $peticion->data() === ['metodo_pago_id' => 12, 'fecha_pago' => '2026-10-15', 'referencia_pago' => '001234567890']
                && $peticion->hasHeader('Content-Type', 'application/json')
                && str_starts_with($peticion->header('Authorization')[0], 'Bearer eyJ');
        });
    }

    public function test_reporte_fallido_por_red_no_reintenta_hasta_otra_accion(): void
    {
        config(['services.api.base_url' => 'https://cms.test/api', 'jwt.secret' => str_repeat('k', 32)]);
        $usuario = new User;
        $usuario->forceFill(['id' => 1]);
        $this->actingAs($usuario, 'web');
        $intentos = 0;
        Http::fake(function () use (&$intentos) {
            $intentos++;
            throw new \Illuminate\Http\Client\ConnectionException('Detalle privado de conexión');
        });
        $respuesta = app(ReservaService::class)->reportarPago(81, 12, '2026-10-15', '000123');
        $this->assertSame(503, $respuesta['estado']);
        $this->assertSame(1, $intentos);
        $this->assertStringNotContainsString('Detalle privado', $respuesta['mensaje']);
    }

    public function test_errores_del_pago_sin_reintentos_ni_cierre_de_sesion(): void
    {
        config(['services.api.base_url' => 'https://cms.test/api', 'jwt.secret' => str_repeat('k', 32)]);
        $usuario = new User;
        $usuario->forceFill(['id' => 1]);
        $this->actingAs($usuario, 'web');
        Http::preventStrayRequests();
        Http::fakeSequence()
            ->push([], 401)->push([], 403)->push([], 404)
            ->push(['message' => 'Reserva no editable.', 'errors' => ['reserva' => ['Selecciona un pasajero.']]], 422)
            ->push([], 429)->push([], 500);

        foreach ([401, 403, 404, 422, 429, 500] as $estado) {
            $respuesta = app(ReservaService::class)->obtenerPago(81);
            $this->assertSame($estado, $respuesta['estado']);
            $this->assertSame([], $respuesta['datos']);
            $this->assertTrue(auth('web')->check());
            if ($estado === 422) {
                $this->assertSame('Reserva no editable.', $respuesta['mensaje']);
                $this->assertSame(['Selecciona un pasajero.'], $respuesta['errores']);
            }
        }
        Http::assertSentCount(6);
    }

    public function test_fallo_de_red_no_expone_excepcion_y_permite_reintentar(): void
    {
        config(['services.api.base_url' => 'https://cms.test/api', 'jwt.secret' => str_repeat('k', 32)]);
        $usuario = new User;
        $usuario->forceFill(['id' => 1]);
        $this->actingAs($usuario, 'web');
        Http::fake(['*' => Http::failedConnection()]);
        $respuesta = app(ReservaService::class)->obtenerPago(81);
        $this->assertSame(503, $respuesta['estado']);
        $this->assertSame([], $respuesta['datos']);
        $this->assertStringNotContainsString('Exception', $respuesta['mensaje']);
    }
}
