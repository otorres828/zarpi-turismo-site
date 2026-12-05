<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\ReservaService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ReservaCancelacionTest extends TestCase
{
    public function test_cancel_posts_bearer_and_clears_confirmation_only_after_success(): void
    {
        config(['services.api.base_url' => 'https://cms.example/api/', 'jwt.secret' => str_repeat('k', 32)]);
        $usuario = new User;
        $usuario->forceFill(['id' => 1]);
        $this->actingAs($usuario, 'web');
        $clave = 'aplicar-reserva:'.hash('sha256', '1|'.session()->getId().'|7335').':confirmada';
        Cache::put($clave, ['reserva_id' => 81], 30);
        Http::preventStrayRequests();
        Http::fake(['*' => Http::sequence()
            ->push(['message' => 'Error interno'], 500)
            ->push(['data' => ['reserva_id' => 81, 'tarifa_id' => 7335, 'estado_pago' => 4]], 200)]);

        $servicio = app(ReservaService::class);
        $this->assertSame(500, $servicio->vaciar(81, 7335)['estado']);
        $this->assertNotNull(Cache::get($clave));
        $this->assertSame(200, $servicio->vaciar(81, 7335)['estado']);
        $this->assertNull(Cache::get($clave));
        $this->assertAuthenticated('web');
        Http::assertSent(function ($peticion) {
            return $peticion->method() === 'POST'
                && $peticion->url() === 'https://cms.example/api/v1/reservas/81/cancelar'
                && str_starts_with($peticion->header('Authorization')[0], 'Bearer eyJ')
                && $peticion->hasHeader('Accept', 'application/json');
        });
    }
}
