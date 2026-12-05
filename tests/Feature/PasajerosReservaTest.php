<?php

namespace Tests\Feature;

use App\Livewire\Checkout\PasajerosReserva;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Livewire\Livewire;
use Tests\TestCase;

class PasajerosReservaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Http::preventStrayRequests();
        $usuario = new User;
        $usuario->forceFill(['id' => 1, 'name' => 'Ana', 'lastname' => 'Perez', 'email' => 'ana@example.com']);
        $this->actingAs($usuario, 'web');
        config(['services.api.base_url' => 'https://cms.example/api/', 'jwt.secret' => str_repeat('k', 32)]);
        Http::fake(['https://cms.example/api/v1/reservas/81/resumen' => Http::response(['data' => [
            'reserva_id' => 81,
            'tarifa_id' => 7335,
            'codigo_referencia' => 'RES-81',
            'fecha_expiracion' => now()->addMinutes(20)->toIso8601String(),
            'cantidad_pasajeros' => 0,
            'cotizacion_provisional' => true,
            'pasajeros' => [],
            'precios' => [
                'monto_pasajes' => ['usd' => '17.00', 'bs' => '14546.22'],
                'descuento_aplicado' => ['usd' => '0.00', 'bs' => '0.00'],
                'tasa_servicio' => ['usd' => '1.25', 'bs' => '1069.57'],
                'monto_total' => ['usd' => '18.25', 'bs' => '15615.79'],
            ],
        ]], 200)]);
        foreach ([
            'programaciones' => ['viaje_id', 'transporte_id'],
            'programacion_tramo_precios' => ['programacion_id', 'origen_terminal_id', 'destino_terminal_id', 'fecha_salida', 'hora_salida', 'fecha_llegada', 'hora_llegada', 'precio'],
            'reservas' => ['usuario_id', 'programacion_id', 'programacion_tramo_precio_id', 'tipos_cambios_id', 'codigo_referencia', 'estado_pago', 'fecha_expiracion', 'monto_pasajes', 'descuento_aplicado', 'tasa_servicio', 'monto_total'],
            'tipos_cambios' => ['valor_usd'],
            'viajes' => ['empresa_id'],
            'empresas' => ['nombre'],
            'transportes' => ['tipo_transporte', 'tipo_asiento'],
            'terminales' => ['nombre'],
            'amenidades' => ['nombre', 'icono'],
            'amenidad_transporte' => ['amenidad_id', 'transporte_id', 'created_at', 'updated_at'],
        ] as $nombre => $campos) {
            Schema::create($nombre, function (Blueprint $tabla) use ($campos) {
                $tabla->id();
                foreach ($campos as $campo) {
                    $tabla->string($campo)->nullable();
                }
            });
        }

        DB::table('empresas')->insert(['id' => 1, 'nombre' => 'SolyMar']);
        DB::table('viajes')->insert(['id' => 1, 'empresa_id' => 1]);
        DB::table('transportes')->insert(['id' => 1, 'tipo_transporte' => 'autobus', 'tipo_asiento' => 'Ejecutivo']);
        DB::table('programaciones')->insert(['id' => 1147, 'viaje_id' => 1, 'transporte_id' => 1]);
        DB::table('terminales')->insert([['id' => 5, 'nombre' => 'Anaco'], ['id' => 4, 'nombre' => 'El Tigre']]);
        DB::table('tipos_cambios')->insert(['id' => 1, 'valor_usd' => '855.66']);
        DB::table('programacion_tramo_precios')->insert([
            'id' => 7335,
            'programacion_id' => 1147,
            'origen_terminal_id' => 5,
            'destino_terminal_id' => 4,
            'fecha_salida' => now()->addDay()->toDateString(),
            'hora_salida' => '14:00:00',
            'fecha_llegada' => now()->addDay()->toDateString(),
            'hora_llegada' => '15:30:00',
            'precio' => '17.00',
        ]);
        DB::table('reservas')->insert([
            'id' => 81,
            'usuario_id' => 1,
            'programacion_id' => 1147,
            'programacion_tramo_precio_id' => 7335,
            'tipos_cambios_id' => 1,
            'codigo_referencia' => 'RES-81',
            'estado_pago' => 1,
            'fecha_expiracion' => now()->addMinutes(20)->toDateTimeString(),
            'monto_pasajes' => '17.00',
            'descuento_aplicado' => '0.00',
            'tasa_servicio' => '1.25',
            'monto_total' => '18.25',
        ]);
    }
    public function test_passenger_draft_can_be_edited_selected_and_restored_without_api_calls(): void
    {
        $pantalla = Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])
            ->assertSee('18.25 USD')
            ->assertSee('15615.79 Bs')
            ->call('agregarPasajero')
            ->set('formulario.nombre', 'Ana Perez')
            ->set('formulario.documento', '12345678')
            ->call('guardarPasajero')
            ->assertHasNoErrors()
            ->assertSet('pasajeros.0.nombre', 'Ana Perez')
            ->call('editarPasajero', 0)
            ->set('formulario.nombre', 'Ana Maria Perez')
            ->call('guardarPasajero')
            ->call('seleccionarPasajero', 0)
            ->assertSet('pasajeros.0.seleccionado', false);

        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])
            ->assertSet('pasajeros.0.nombre', 'Ana Maria Perez')
            ->assertSet('pasajeros.0.seleccionado', false);
        $this->assertSame('18.25', $pantalla->get('reserva.precios.monto_total.usd'));
        Http::assertSentCount(2);
    }

    public function test_invalid_and_duplicate_documents_are_rejected(): void
    {
        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])
            ->call('agregarPasajero')
            ->call('guardarPasajero')
            ->assertHasErrors(['formulario.nombre', 'formulario.documento'])
            ->set('formulario.nombre', 'Ana Perez')
            ->set('formulario.documento', '12345678')
            ->call('guardarPasajero')
            ->call('agregarPasajero')
            ->set('formulario.nombre', 'Otra persona')
            ->set('formulario.documento', '12345678')
            ->call('guardarPasajero')
            ->assertHasErrors('formulario.documento');
    }

    public function test_expired_reservation_cannot_accept_a_draft_action(): void
    {
        $pantalla = Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81]);
        $this->travel(21)->minutes();
        $pantalla->call('agregarPasajero')
            ->assertRedirect(route('trip', ['programacion_tramo_id' => 7335]));
        $this->assertNull(session('reserva_pasajeros'));
    }

    public function test_other_reservation_draft_is_not_loaded(): void
    {
        session(['reserva_pasajeros' => ['reserva_id' => 99, 'pasajeros' => [['nombre' => 'Otro cliente']]]]);
        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])
            ->assertSet('pasajeros', [])
            ->assertDontSee('Otro cliente');
    }

    public function test_reservation_of_another_user_is_forbidden(): void
    {
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        DB::table('reservas')->where('id', 81)->update(['usuario_id' => 2]);
        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->assertNotFound();
    }

    public function test_reservation_without_owner_is_not_available(): void
    {
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        DB::table('reservas')->where('id', 81)->update(['usuario_id' => null]);
        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->assertNotFound();
    }

    public function test_owner_is_revalidated_on_livewire_updates(): void
    {
        $pantalla = Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81]);
        $otroUsuario = new User;
        $otroUsuario->forceFill(['id' => 2, 'name' => 'Otra', 'lastname' => 'Persona', 'email' => 'otro@example.com']);
        $this->actingAs($otroUsuario, 'web');
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        $pantalla->call('agregarPasajero')->assertNotFound();
        $this->assertNull(session('reserva_pasajeros'));
    }

    public function test_reservation_from_another_segment_is_rejected(): void
    {
        DB::table('reservas')->where('id', 81)->update(['programacion_tramo_precio_id' => 999]);
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81]);
    }

    public function test_summary_is_requested_with_bearer_and_is_cleared_on_failure(): void
    {
        $pantalla = Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])
            ->assertSee('18.25 USD');

        Http::assertSent(function ($peticion) {
            return $peticion->method() === 'GET'
                && $peticion->url() === 'https://cms.example/api/v1/reservas/81/resumen'
                && str_starts_with($peticion->header('Authorization')[0], 'Bearer eyJ')
                && $peticion->hasHeader('Accept', 'application/json');
        });

        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::fake(['*' => Http::response(['message' => 'Internal server error'], 500)]);
        $pantalla->call('cargarResumen')
            ->assertSet('reserva', [])
            ->assertSee('Reintentar')
            ->assertDontSee('18.25 USD')
            ->assertDontSee('Internal server error');
        $this->assertAuthenticated('web');
    }


}
