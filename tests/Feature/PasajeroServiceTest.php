<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\PasajeroService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PasajeroServiceTest extends TestCase
{
    public function test_add_and_remove_use_the_contract_methods_and_ids(): void
    {
        config(['services.api.base_url' => 'https://cms.example/api/', 'jwt.secret' => str_repeat('k', 32)]);
        $usuario = new User;
        $usuario->forceFill(['id' => 1]);
        $this->actingAs($usuario, 'web');
        Http::preventStrayRequests();
        Http::fake(['*' => Http::response(['data' => ['reserva_id' => 81]], 200)]);

        $servicio = app(PasajeroService::class);
        $this->assertSame(200, $servicio->agregarViajero(81, 12)['estado']);
        $this->assertSame(200, $servicio->removerViajero(81, 456)['estado']);
        $this->assertSame(200, $servicio->agregarViajero(81, 13, false)['estado']);

        Http::assertSent(function ($peticion) {
            return $peticion->method() === 'POST'
                && $peticion->url() === 'https://cms.example/api/v1/reservas/pasajero/81/12/agregar'
                && $peticion->data() === ['con_asiento' => true]
                && str_starts_with($peticion->header('Authorization')[0], 'Bearer eyJ');
        });
        Http::assertSent(function ($peticion) {
            return $peticion->method() === 'DELETE'
                && $peticion->url() === 'https://cms.example/api/v1/reservas/pasajero/81/456/remover'
                && $peticion->hasHeader('Accept', 'application/json');
        });
        Http::assertSent(function ($peticion) {
            return $peticion->method() === 'POST'
                && $peticion->url() === 'https://cms.example/api/v1/reservas/pasajero/81/13/agregar'
                && $peticion->data() === ['con_asiento' => false];
        });
        Http::assertSentCount(3);
    }
}
