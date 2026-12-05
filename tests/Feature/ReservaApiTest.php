<?php

namespace Tests\Feature;

use App\Livewire\Viajes\DetalleViaje;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use App\Services\CotizacionService;
use App\Services\ReservaService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Mockery;
use Tests\TestCase;

class ReservaApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['services.api.base_url' => 'https://cms.example/api/']);
        config(['jwt.secret' => str_repeat('k', 32)]);
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('lastname');
            $table->string('email');
            $table->string('password')->nullable();
            $table->integer('status');
            $table->rememberToken();
            $table->timestamps();
        });
        DB::table('users')->insert(['id' => 1, 'name' => 'Oliver', 'lastname' => 'Torres', 'email' => 'viajero@example.com', 'status' => 1]);
        Cache::flush();
        Http::preventStrayRequests();
    }

    protected function tearDown(): void
    {
        Auth::logout();
        Schema::dropIfExists('users');
        parent::tearDown();
    }

    protected function reserva(): array
    {
        return [
            'reserva_id' => 81,
            'codigo_referencia' => 'RES-81',
            'tarifa_id' => 17,
            'programacion_id' => 99,
            'estado_pago' => 1,
            'fecha_expiracion' => now()->addMinutes(20)->toIso8601String(),
            'precios' => [
                'monto_pasajes' => ['usd' => '17.00', 'bs' => '14546.22'],
                'descuento_aplicado' => ['usd' => '0.00', 'bs' => '0.00'],
                'tasa_servicio' => ['usd' => '1.25', 'bs' => '1069.57'],
                'monto_total' => ['usd' => '18.25', 'bs' => '15615.79'],
            ],
        ];
    }

    public function test_get_token_reuses_it_for_five_minutes_then_generates_another(): void
    {
        $this->actingAs(User::findOrFail(1), 'web');
        $servicio = app(ReservaService::class);
        $token = $servicio->getToken();

        $this->travel(4)->minutes();
        $this->assertSame($token, $servicio->getToken());

        $this->travel(2)->minutes();
        $this->assertNotSame($token, $servicio->getToken());
        $this->travelBack();
    }

    protected function prepararDetalle(): void
    {
        $servicio = Mockery::mock(CotizacionService::class)->makePartial();
        $servicio->shouldReceive('obtener')->andReturn([
            'mensaje' => '', 'errores' => [], 'estado' => 200,
            'datos' => [
                'tarifa_id' => 17,
                'empresa' => ['nombre' => 'Empresa API'],
                'origen' => ['id' => 2, 'nombre' => 'Origen'],
                'destino' => ['id' => 3, 'nombre' => 'Destino'],
                'salida' => now()->addDay()->toIso8601String(),
                'llegada' => now()->addDay()->addHours(2)->toIso8601String(),
                'transporte' => ['tipo' => 'autobus', 'modelo' => 'Modelo', 'tipo_asiento' => 'Ejecutivo', 'amenidades' => []],
                'precios' => $this->reserva()['precios'],
                'tipo_cambio' => ['valor_usd' => '855.66'],
                'cupos_disponibles' => 4,
            ],
        ]);
        $this->app->instance(CotizacionService::class, $servicio);
    }

    public function test_post_sends_only_tariff_and_private_bearer_and_does_not_query_models(): void
    {
        $this->actingAs(User::findOrFail(1), 'web');
        Http::fake(['*' => Http::response(['data' => $this->reserva()])]);
        DB::enableQueryLog();
        DB::flushQueryLog();
        $resultado = app(ReservaService::class)->aplicar(17);
        $this->assertSame(81, $resultado['datos']['reserva_id']);
        $this->assertSame('15615.79', $resultado['datos']['precios']['monto_total']['bs']);
        $this->assertSame([], DB::getQueryLog());
        DB::disableQueryLog();
        Http::assertSent(function ($peticion) {
            return $peticion->method() === 'POST'
                && $peticion->url() === 'https://cms.example/api/v1/reservas/aplicar'
                && $peticion->data() === ['tarifa_id' => 17]
                && str_starts_with($peticion->header('Authorization')[0], 'Bearer eyJ')
                && $peticion->hasHeader('Accept', 'application/json');
        });

        app(ReservaService::class)->aplicar(17);
        Http::assertSentCount(1);
    }

    public function test_continue_opens_login_without_a_token_and_redirects_after_confirmation(): void
    {
        $this->prepararDetalle();
        Livewire::test(DetalleViaje::class, ['programacion_tramo_id' => 17])
            ->call('continuar')->assertSet('mostrarLogin', true);
        Http::assertNothingSent();

        $this->actingAs(User::findOrFail(1), 'web');
        Http::fake(['*' => Http::response(['data' => $this->reserva()])]);
        Livewire::test(DetalleViaje::class, ['programacion_tramo_id' => 17])
            ->assertDontSee('token-secreto-prueba')
            ->call('continuar')
            ->assertRedirect(route('checkout.passengers', ['programacion_tramo_id' => 17, 'reserva_id' => 81]));
        $this->assertNull(session('reserva_api'));
        $this->assertNull(session('reserva_usuario_id'));
    }

    public function test_unauthorized_forgets_token_and_validation_errors_are_returned(): void
    {
        $this->actingAs(User::findOrFail(1), 'web');
        Http::fake(['*' => Http::response(['message' => 'Unauthenticated'], 401)]);
        $this->assertSame(401, app(ReservaService::class)->aplicar(17)['estado']);
        $this->assertAuthenticated('web');

        Http::swap(new \Illuminate\Http\Client\Factory());
        $this->actingAs(User::findOrFail(1), 'web');
        Http::fake(['*' => Http::response(['errors' => ['tarifa_id' => ['No hay cupos disponibles.']]], 422)]);
        $respuesta = app(ReservaService::class)->aplicar(17);
        $this->assertSame([], $respuesta['datos']);
        $this->assertSame(['No hay cupos disponibles.'], $respuesta['errores']);
    }

    public function test_reservation_failure_dispatches_an_alert_without_logging_out(): void
    {
        $this->prepararDetalle();
        $this->actingAs(User::findOrFail(1), 'web');
        Http::fake(['*' => Http::response(['message' => 'Unauthenticated'], 401)]);

        Livewire::test(DetalleViaje::class, ['programacion_tramo_id' => 17])
            ->call('continuar')
            ->assertDispatched('error')
            ->assertSet('mostrarLogin', false);

        $this->assertAuthenticated('web');
    }

    public function test_http_errors_connections_and_invalid_responses_are_not_successful(): void
    {
        $this->actingAs(User::findOrFail(1), 'web');
        foreach ([403, 404, 429, 500] as $estado) {
            Http::swap(new \Illuminate\Http\Client\Factory());
            Http::fake(['*' => Http::response(['message' => 'SQLSTATE secreto'], $estado)]);
            $resultado = app(ReservaService::class)->aplicar(17);
            $this->assertSame([], $resultado['datos']);
            $this->assertStringNotContainsString('SQLSTATE', $resultado['mensaje']);
        }

        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::fake(['*' => Http::failedConnection()]);
        $this->assertSame(503, app(ReservaService::class)->aplicar(17)['estado']);

        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::fake(['*' => Http::response(['data' => array_replace($this->reserva(), ['tarifa_id' => 999])])]);
        $this->assertSame([], app(ReservaService::class)->aplicar(17)['datos']);
    }

    public function test_an_inflight_request_prevents_duplicate_post(): void
    {
        $this->actingAs(User::findOrFail(1), 'web');
        $clave = 'aplicar-reserva:'.hash('sha256', Auth::guard('web')->id().'|'.session()->getId().'|17');
        $bloqueo = Cache::lock($clave, 30);
        $bloqueo->get();
        try {
            $this->assertSame(409, app(ReservaService::class)->aplicar(17)['estado']);
            Http::assertNothingSent();
        } finally {
            $bloqueo->release();
        }
    }

    public function test_confirmation_cache_is_not_shared_between_users(): void
    {
        Http::fake(['*' => Http::response(['data' => $this->reserva()], 200)]);
        $this->actingAs(User::findOrFail(1), 'web');
        $this->assertSame(200, app(ReservaService::class)->aplicar(17)['estado']);

        $otroUsuario = new User;
        $otroUsuario->forceFill(['id' => 2, 'name' => 'Otro', 'email' => 'otro@example.com']);
        $this->actingAs($otroUsuario, 'web');
        $this->assertSame(200, app(ReservaService::class)->aplicar(17)['estado']);
        Http::assertSentCount(2);
    }

    public function test_logout_clears_the_private_client_session(): void
    {
        $this->actingAs(User::findOrFail(1), 'web');
        session([

            'reserva_api' => $this->reserva(),
        ]);

        Livewire::test(\App\Livewire\Perfil\CuentaMenu::class)
            ->assertDontSee('token-secreto-prueba')
            ->call('logout')
            ->assertRedirect(route('home'));

        $this->assertGuest('web');
        $this->assertNull(session('reserva_api'));
    }
}
