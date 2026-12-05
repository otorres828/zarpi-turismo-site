<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\CuponService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CuponServiceTest extends TestCase
{
    public function test_remover_usa_delete_sin_cuerpo_y_preserva_error_de_reserva(): void
    {
        config(['services.api.base_url' => 'https://cms.test/api', 'jwt.secret' => str_repeat('k', 32)]);
        $usuario = new User;
        $usuario->forceFill(['id' => 1]);
        $this->actingAs($usuario, 'web');
        Http::preventStrayRequests();
        Http::fakeSequence()
            ->push(['data' => ['reserva_id' => 81]], 200)
            ->push(['data' => ['reserva_id' => 81]], 200)
            ->push(['errors' => ['reserva' => ['Reserva no editable.']]], 422)
            ->push(['message' => 'Reserva vencida.'], 422);
        $servicio = app(CuponService::class);
        $this->assertSame(200, $servicio->remover(81)['estado']);
        $this->assertSame(200, $servicio->remover(81)['estado']);
        $this->assertSame(['Reserva no editable.'], $servicio->remover(81)['errores']);
        $this->assertSame(['Reserva vencida.'], $servicio->remover(81)['errores']);
        Http::assertSent(function ($peticion) {
            return $peticion->method() === 'DELETE'
                && $peticion->url() === 'https://cms.test/api/v1/reservas/81/cupon/remover'
                && $peticion->body() === ''
                && $peticion->hasHeader('Accept', 'application/json')
                && str_starts_with($peticion->header('Authorization')[0], 'Bearer eyJ');
        });
        Http::assertSentCount(4);
    }

    public function test_peticion_usa_jwt_y_solo_codigo_y_devuelve_validaciones(): void
    {
        config(['services.api.base_url' => 'https://cms.test/api', 'jwt.secret' => str_repeat('k', 32)]);
        $usuario = new User;
        $usuario->forceFill(['id' => 1]);
        $this->actingAs($usuario, 'web');
        Http::preventStrayRequests();
        Http::fakeSequence()->push(['data' => ['reserva_id' => 81]], 200)
            ->push(['errors' => ['codigo' => ['Código inválido.'], 'cupon' => ['Cupón vencido.'], 'reserva' => ['Selecciona un pasajero.']]], 422)
            ->push([], 401)->push([], 403)->push([], 404);

        $servicio = app(CuponService::class);
        $this->assertSame(['reserva_id' => 81], $servicio->aplicar(81, 'TEST')['datos']);
        $this->assertSame(['Código inválido.', 'Cupón vencido.', 'Selecciona un pasajero.'], $servicio->aplicar(81, 'INVALIDO')['errores']);
        foreach ([401, 403, 404] as $estado) {
            $this->assertSame($estado, $servicio->aplicar(81, 'TEST')['estado']);
            $this->assertTrue(auth('web')->check());
        }
        Http::assertSent(function ($peticion) {
            return $peticion->method() === 'POST'
                && $peticion->url() === 'https://cms.test/api/v1/reservas/81/cupon/aplicar'
                && $peticion->data() === ['codigo' => 'TEST']
                && $peticion->hasHeader('Accept', 'application/json')
                && str_starts_with($peticion->header('Authorization')[0], 'Bearer eyJ');
        });
        Http::assertSentCount(5);
    }
}
