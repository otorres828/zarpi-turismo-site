<?php

namespace Tests\Feature;

use App\Livewire\Checkout\PasajerosReserva;
use App\Livewire\Components\PasajerosLista;
use App\Models\User;
use App\Services\PasajeroService;
use App\Services\ReservaService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Mockery;
use Tests\TestCase;

class PasajerosComponentesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $usuario = new User;
        $usuario->forceFill(['id' => 1, 'name' => 'Ana', 'lastname' => 'Perez', 'email' => 'ana@example.com']);
        $this->actingAs($usuario, 'web');

        Schema::create('reservas', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->integer('usuario_id');
            $tabla->integer('programacion_tramo_precio_id');
            $tabla->integer('estado_pago');
            $tabla->dateTime('fecha_expiracion');
        });
        Schema::create('viajeros', function (Blueprint $tabla) {
            $tabla->id();
            $tabla->integer('usuario_id');
            $tabla->string('nombre');
            $tabla->string('apellido');
            $tabla->integer('tipo_documento')->nullable();
            $tabla->text('documento_identidad')->nullable();
            $tabla->string('documento_identidad_hash')->nullable();
            $tabla->date('fecha_nacimiento');
            $tabla->string('tipo_pasajero');
            $tabla->integer('estatus');
            $tabla->timestamps();
        });
        DB::table('reservas')->insert([
            'id' => 81,
            'usuario_id' => 1,
            'programacion_tramo_precio_id' => 7335,
            'estado_pago' => 1,
            'fecha_expiracion' => now()->addMinutes(20)->toDateTimeString(),
        ]);
        DB::table('viajeros')->insert([
            'id' => 12,
            'usuario_id' => 1,
            'nombre' => 'Ana',
            'apellido' => 'Perez',
            'tipo_documento' => 1,
            'fecha_nacimiento' => '1990-01-01',
            'tipo_pasajero' => 'adulto',
            'estatus' => 1,
        ]);
    }

    public function test_mis_viajeros_reutiliza_el_listado_y_el_modal_sin_requerir_una_reserva(): void
    {
        DB::table('reservas')->delete();

        $url = route('mis-viajeros.index');
        $this->get(route('cuenta.index'))->assertOk()->assertSee($url);
        $this->get($url)->assertOk()
            ->assertSee('Mis viajeros')->assertSee('Ruta de la cuenta')
            ->assertSee('Agregar viajero')->assertSee('Editar viajero')->assertSee('Eliminar viajero')
            ->assertDontSee('seleccionarPasajero', false)->assertDontSee('Asiento del infante');

        $lista = Livewire::test(PasajerosLista::class)
            ->assertSet('reservaId', null)
            ->assertSet('viajeros.0.nombre', 'Ana')
            ->call('seleccionarPasajero', 12)->assertNotDispatched('agregar-pasajero');

        $datos = [
            'nombre' => 'Luis', 'apellido' => 'Gil', 'tipo' => 'adulto', 'tipoDocumento' => '1',
            'documento' => '12345678', 'fechaNacimiento' => '1991-05-03',
        ];
        $lista->call('guardarPasajero', array_replace($datos, ['apellido' => ' ']))
            ->assertHasErrors('formulario.apellido')
            ->call('guardarPasajero', $datos)->assertHasNoErrors()->assertSet('viajeros.1.nombre', 'Luis');
        $viajero = \App\Models\Viajero::where('nombre', 'Luis')->firstOrFail();
        $this->assertEquals(1, $viajero->usuario_id);
        $this->assertSame('12345678', $viajero->documento_identidad);
        $this->assertNotSame('12345678', $viajero->getRawOriginal('documento_identidad'));

        $lista->call('guardarPasajero', array_replace($datos, ['nombre' => 'Luis José']), $viajero->id)
            ->assertHasNoErrors()->assertSet('viajeros.1.nombre', 'Luis José')
            ->call('eliminarPasajero', $viajero->id)
            ->assertNotDispatched('remover-pasajero')->assertCount('viajeros', 1);
        $this->assertDatabaseHas('viajeros', ['id' => $viajero->id, 'nombre' => 'Luis José', 'estatus' => 0]);
        Livewire::test(PasajerosLista::class)->assertCount('viajeros', 1);
    }

    public function test_mis_viajeros_protege_la_ruta_y_los_registros_de_otras_cuentas(): void
    {
        DB::table('viajeros')->where('id', 12)->update(['usuario_id' => 2]);

        Livewire::test(PasajerosLista::class)->assertSet('viajeros', [])
            ->call('eliminarPasajero', 12)->assertNotFound();
        Livewire::test(PasajerosLista::class)->call('guardarPasajero', [
            'nombre' => 'Luis', 'apellido' => 'Gil', 'tipo' => 'adulto', 'tipoDocumento' => '1',
            'documento' => '12345678', 'fechaNacimiento' => '1991-05-03',
        ], 12)->assertNotFound();
        $this->assertDatabaseHas('viajeros', ['id' => 12, 'nombre' => 'Ana', 'estatus' => 1]);

        auth('web')->forgetUser();
        $this->get(route('mis-viajeros.index'))->assertRedirect(route('login'));
    }

    private function resumen(): array
    {
        return [
            'reserva_id' => 81,
            'tarifa_id' => 7335,
            'codigo_referencia' => 'RES-81',
            'cupon' => null,
            'fecha_expiracion' => now()->addMinutes(20)->toIso8601String(),
            'pasajeros' => [['viajero_id' => 12, 'pasaje_id' => 456]],
            'empresa' => ['nombre' => 'SolyMar', 'servicio' => 'Autobús', 'icono_transporte' => 'directions_bus'],
            'terminales' => ['origen' => 'Anaco', 'destino' => 'El Tigre'],
            'horarios' => ['hora_salida' => '02:00 PM', 'hora_llegada' => '03:30 PM', 'fecha_salida' => '2026-10-14'],
            'precios' => [
                'monto_pasajes' => ['usd' => '17.00', 'bs' => '14546.22'],
                'descuento_aplicado' => ['usd' => '0.00', 'bs' => '0.00'],
                'tasa_servicio' => ['usd' => '1.25', 'bs' => '1069.57'],
                'monto_total' => ['usd' => '18.25', 'bs' => '15615.79'],
            ],
        ];
    }

    public function test_pasajeros_muestra_skeleton_antes_de_consultar_resumen_y_prioriza_importes(): void
    {
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerResumen')->once()->andReturn(['estado' => 200, 'datos' => $this->resumen()]);
        $this->instance(ReservaService::class, $servicio);

        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])
            ->assertSet('reserva', [])
            ->assertSee('Cargando los pasajeros y el resumen…')
            ->call('cargarResumen')
            ->assertSeeInOrder(['Resumen de pago', 'Tu viaje de ida'])
            ->assertDontSee('Ver detalles')
            ->assertSee('continuarCompra()', false);
    }

    private function datosPago(array $tipos = [1, 1, 2, 2]): array
    {
        $datos = $this->resumen();
        $datos['pasajeros'][0] = array_merge($datos['pasajeros'][0], [
            'nombre' => 'Ana',
            'apellido' => 'Perez',
            'tipo_pasajero' => 'adulto',
            'documento_identidad' => 'V-001234',
            'con_asiento' => true,
        ]);
        $datos['cupon'] = ['codigo' => 'TEST', 'descuento' => ['usd' => '3.00', 'bs' => '2630.37']];
        $datos['pago']['datos_bancarios'] = [];
        foreach ($tipos as $indice => $tipo) {
            $datos['pago']['datos_bancarios'][] = [
                'id' => $indice + 10,
                'tipo' => $tipo,
                'banco' => 'Banco '.$indice,
                'nombre_titular' => 'Titular',
                'tipo_documento' => 'J',
                'numero_documento' => '001234',
                'numero_cuenta_telefono' => '0105123456789',
                'tipo_cuenta' => $tipo === 2 ? 'corriente' : null,
            ];
        }

        return $datos;
    }

    public function test_reportar_pago_muestra_pendiente_sin_reemplazar_resumen_ni_repetir_consultas(): void
    {
        config(['services.api.base_url' => 'https://cms.test/api', 'jwt.secret' => str_repeat('k', 32)]);
        $datos = $this->datosPago();
        $datos['cupos_disponibles'] = 0;
        $confirmacion = ['reserva_id' => 81, 'codigo_referencia' => 'WEB-ABC1234567', 'telefono_empresa' => '+58 (412) 123-4567', 'estado_pago' => 3];
        \Illuminate\Support\Facades\Http::preventStrayRequests();
        \Illuminate\Support\Facades\Http::fakeSequence()->push(['data' => $datos], 200)->push(['data' => $confirmacion], 200);

        $pantalla = Livewire::test(\App\Livewire\Checkout\PagoReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])
            ->call('cargarPago')
            ->assertDontSee('El reporte de pago estará disponible próximamente')
            ->call('reportarPago', 10, today()->toDateString(), '001234567890')
            ->assertSet('pagoReportado', true)
            ->assertSet('reserva', $datos)
            ->assertDispatched('pago-reportado')
            ->assertRedirect(route('checkout.pending', ['reserva_id' => 81]))
            ->call('cargarPago')->call('reportarPago', 10, today()->toDateString(), '001234567890');

        $this->assertSame($confirmacion, session('checkout-pago-pendiente.1.81'));
        Livewire::test(\App\Livewire\Checkout\PendienteReserva::class, ['reserva_id' => 81])
            ->assertSee('Tu pago está pendiente de verificación')
            ->assertSee('La empresa revisará el pago reportado.')
            ->assertSee('WEB-ABC1234567')->assertSee('Copiar localizador')
            ->assertSee('https://wa.me/584121234567', false)
            ->assertDontSee('fecha-pago', false)->assertDontSee('Volver a pasajeros')
            ->assertDontSee('Resumen de pago');

        $this->assertNull(session('checkout-pago-pendiente.1.81'));
        Livewire::test(\App\Livewire\Checkout\PendienteReserva::class, ['reserva_id' => 81])
            ->assertRedirect(route('lookup'));
        \Illuminate\Support\Facades\Http::assertSentCount(2);
        \Illuminate\Support\Facades\Http::assertSent(function ($peticion) {
            return $peticion->method() === 'POST'
                && $peticion->url() === 'https://cms.test/api/v1/reservas/81/pago/reportar'
                && $peticion->data() === ['metodo_pago_id' => 10, 'fecha_pago' => today()->toDateString(), 'referencia_pago' => '001234567890']
                && $peticion->hasHeader('Content-Type', 'application/json')
                && $peticion->hasHeader('Accept', 'application/json')
                && str_starts_with($peticion->header('Authorization')[0], 'Bearer eyJ');
        });
    }

    public function test_reintento_tras_respuesta_perdida_admite_reserva_ya_pendiente(): void
    {
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerPago')->once()->andReturn(['estado' => 200, 'datos' => $this->datosPago()]);
        $servicio->shouldReceive('reportarPago')->once()->with(81, 10, today()->toDateString(), '001234')
            ->andReturn(['estado' => 503, 'datos' => [], 'mensaje' => 'No pudimos recibir la confirmación.', 'errores' => []]);
        $servicio->shouldReceive('reportarPago')->once()->with(81, 10, today()->toDateString(), '001234')
            ->andReturn(['estado' => 200, 'datos' => ['reserva_id' => 81, 'codigo_referencia' => 'WEB-REINTENTO', 'telefono_empresa' => null, 'estado_pago' => 3]]);
        $this->instance(ReservaService::class, $servicio);
        $pantalla = Livewire::test(\App\Livewire\Checkout\PagoReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])
            ->call('cargarPago')->call('reportarPago', 10, today()->toDateString(), '001234')
            ->assertSet('pagoReportado', false);
        DB::table('reservas')->where('id', 81)->update(['estado_pago' => 3]);
        $pantalla->call('reportarPago', 10, today()->toDateString(), '001234')
            ->assertSet('pagoReportado', true)
            ->assertRedirect(route('checkout.pending', ['reserva_id' => 81]));
        Livewire::test(\App\Livewire\Checkout\PendienteReserva::class, ['reserva_id' => 81])
            ->assertSee('WEB-REINTENTO');
    }

    public function test_reportar_pago_valida_campos_y_conserva_resumen_ante_error(): void
    {
        $datos = $this->datosPago();
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerPago')->once()->andReturn(['estado' => 200, 'datos' => $datos]);
        $servicio->shouldReceive('reportarPago')->once()->with(81, 10, today()->toDateString(), '000123')->andReturn([
            'estado' => 422, 'datos' => [], 'mensaje' => 'La referencia de pago ya fue registrada.',
            'errores' => ['referencia_pago' => ['La referencia de pago ya fue registrada.'], 'reserva' => ['Revisa la reserva.']],
        ]);
        $this->instance(ReservaService::class, $servicio);
        $pantalla = Livewire::test(\App\Livewire\Checkout\PagoReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])
            ->call('cargarPago')
            ->call('reportarPago', 999, today()->addDay()->toDateString(), '')
            ->assertHasErrors(['metodo_pago_id', 'fecha_pago', 'referencia_pago'])
            ->call('reportarPago', 10, today()->subDays(8)->toDateString(), str_repeat('0', 256))
            ->assertHasErrors(['fecha_pago', 'referencia_pago'])
            ->call('reportarPago', 10, today()->toDateString(), '000123')
            ->assertHasErrors('referencia_pago')->assertHasErrors('reserva')
            ->assertSet('reserva', $datos)->assertSet('pagoReportado', false)
            ->assertSee('La referencia de pago ya fue registrada.');
    }

    public function test_reportar_pago_respeta_retry_after_y_no_habilita_cuentas_de_plataforma(): void
    {
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerPago')->once()->andReturn(['estado' => 200, 'datos' => $this->datosPago()]);
        $servicio->shouldReceive('reportarPago')->once()->andReturn(['estado' => 429, 'datos' => [], 'mensaje' => 'Espera antes de reintentar.', 'errores' => [], 'reintentar_en' => 60]);
        $this->instance(ReservaService::class, $servicio);
        Livewire::test(\App\Livewire\Checkout\PagoReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])
            ->call('cargarPago')->call('reportarPago', 10, today()->toDateString(), '000123')
            ->call('reportarPago', 10, today()->toDateString(), '000123')
            ->assertSet('pagoReportado', false)->assertSee('segundos antes de reintentar');

        $datos = $this->datosPago();
        $datos['pago'] = [];
        $plataforma = Mockery::mock(ReservaService::class);
        $plataforma->shouldReceive('obtenerPago')->once()->andReturn(['estado' => 200, 'datos' => $datos]);
        $this->instance(ReservaService::class, $plataforma);
        Livewire::test(\App\Livewire\Checkout\PagoReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])
            ->call('cargarPago')->assertSet('reserva', [])
            ->assertSee('todavía no está disponible por este medio')
            ->assertDontSee('reportar-pago', false);
    }

    public function test_ruta_pendiente_consume_sesion_y_recarga_redirige_sin_consultar_api(): void
    {
        \Illuminate\Support\Facades\Http::preventStrayRequests();
        session()->put('checkout-pago-pendiente.1.81', [
            'reserva_id' => 81, 'codigo_referencia' => 'WEB-RUTA', 'estado_pago' => 3, 'telefono_empresa' => null,
        ]);
        $this->get(route('checkout.pending', ['reserva_id' => 81]))
            ->assertOk()->assertSee('WEB-RUTA')->assertSee('Tu pago está pendiente de verificación')
            ->assertDontSee('fecha-pago', false)->assertDontSee('Resumen de pago');
        $this->get(route('checkout.pending', ['reserva_id' => 81]))->assertRedirect(route('lookup'));
        \Illuminate\Support\Facades\Http::assertNothingSent();
    }

    public function test_pendiente_no_lee_confirmacion_de_otro_usuario(): void
    {
        session()->put('checkout-pago-pendiente.1.81', [
            'reserva_id' => 81, 'codigo_referencia' => 'PRIVADO', 'estado_pago' => 3,
        ]);
        $otro = new User;
        $otro->forceFill(['id' => 2, 'name' => 'Otro', 'email' => 'otro@example.com']);
        $this->actingAs($otro, 'web');
        Livewire::test(\App\Livewire\Checkout\PendienteReserva::class, ['reserva_id' => 81])
            ->assertRedirect(route('lookup'))->assertDontSee('PRIVADO');
        $this->assertNotNull(session('checkout-pago-pendiente.1.81'));
    }

    public function test_confirmacion_no_inventa_whatsapp_sin_telefono_internacional(): void
    {
        foreach ([null, '', '04121234567', 'telefono inválido'] as $telefono) {
            session()->put('checkout-pago-pendiente.1.81', [
                'reserva_id' => 81, 'codigo_referencia' => 'WEB-PRUEBA', 'telefono_empresa' => $telefono, 'estado_pago' => 3,
            ]);
            Livewire::test(\App\Livewire\Checkout\PendienteReserva::class, ['reserva_id' => 81])
                ->assertSet('whatsappEmpresa', '')
                ->assertDontSee('Contactar a la empresa')->assertDontSee('https://wa.me/', false);
        }
    }

    public function test_pago_consulta_get_con_jwt_y_recuerda_cuentas_por_metodo(): void
    {
        config(['services.api.base_url' => 'https://cms.test/api', 'jwt.secret' => str_repeat('k', 32)]);
        \Illuminate\Support\Facades\Http::preventStrayRequests();
        \Illuminate\Support\Facades\Http::fake(['https://cms.test/api/v1/reservas/81/pago' => \Illuminate\Support\Facades\Http::response(['data' => $this->datosPago()])]);

        Livewire::test(\App\Livewire\Checkout\PagoReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])
            ->call('cargarPago')
            ->assertSee('Continuar')->assertSee('fecha-pago', false)->assertSee('referencia-pago', false)
            ->assertSee('TEST')->assertSee('18.25')->assertSee('15615.79')
            ->assertSee('Anaco')->assertSee('El Tigre')
            ->assertSee('Ana Perez')->assertSee('V-001234')->assertSee('Con asiento')
            ->assertDontSee('Aplicar cupón')->assertDontSee('Remover cupón')->assertDontSee('Confirmar pago')
            ->assertSee('pagoCuentas', false)->assertSee('0105123456789');

        \Illuminate\Support\Facades\Http::assertSentCount(1);
        \Illuminate\Support\Facades\Http::assertSent(function ($peticion) {
            return $peticion->method() === 'GET'
                && $peticion->url() === 'https://cms.test/api/v1/reservas/81/pago'
                && $peticion->body() === ''
                && $peticion->hasHeader('Accept', 'application/json')
                && str_starts_with($peticion->header('Authorization')[0], 'Bearer eyJ');
        });
    }

    public function test_pago_muestra_una_modalidad_sin_tabs_y_maneja_errores_sin_datos_anteriores(): void
    {
        foreach ([1, 2] as $tipo) {
            $servicio = Mockery::mock(ReservaService::class);
            $servicio->shouldReceive('obtenerPago')->once()->andReturn(['estado' => 200, 'datos' => $this->datosPago([$tipo])]);
            $servicio->shouldReceive('obtenerPago')->once()->andReturn(['estado' => 422, 'datos' => [], 'mensaje' => 'Reserva no editable.', 'errores' => []]);
            $this->instance(ReservaService::class, $servicio);
            Livewire::test(\App\Livewire\Checkout\PagoReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])
                ->call('cargarPago')->assertSee('0105123456789')
                ->assertSee('metodos.length > 1', false)
                ->call('cargarPago')->assertSet('reserva', [])
                ->assertSee('Reserva no editable.')->assertDontSee('0105123456789');
        }
    }

    public function test_pago_rechaza_contrato_ajeno_y_reserva_vencida(): void
    {
        $datos = $this->datosPago();
        $datos['reserva_id'] = 999;
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerPago')->once()->andReturn(['estado' => 200, 'datos' => $datos]);
        $this->instance(ReservaService::class, $servicio);
        Livewire::test(\App\Livewire\Checkout\PagoReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])
            ->call('cargarPago')->assertSet('reserva', [])->assertSet('estadoError', 503);

        DB::table('reservas')->where('id', 81)->update(['fecha_expiracion' => now()->subMinute()]);
        Livewire::test(\App\Livewire\Checkout\PagoReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])
            ->call('cargarPago')->assertRedirect(route('trip', ['programacion_tramo_id' => 7335]));
    }

    public function test_seleccion_de_infante_envia_solo_el_identificador_del_viajero(): void
    {
        DB::table('viajeros')->where('id', 12)->update(['id' => 120000, 'tipo_pasajero' => 'infante']);

        Livewire::test(PasajerosLista::class, ['tarifaId' => 7335, 'reservaId' => 81])
            ->assertDontSee('Con asiento')->assertDontSee('Sin asiento')
            ->call('seleccionarPasajero', 120000)
            ->assertDispatched('agregar-pasajero', fn ($evento, $datos) => $datos === ['viajeroId' => 120000])
            ->call('sincronizarPasajeros', 81, [['viajero_id' => 120000, 'con_asiento' => true]])
            ->assertSet('seleccionados', [120000])
            ->assertSet('viajeroProcesando', null)
            ->call('seleccionarPasajero', 120000)
            ->assertDispatched('remover-pasajero', viajeroId: 120000);
    }

    public function test_contacto_muestra_correo_autenticado_sin_formulario_y_no_bloquea_continuar(): void
    {
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerResumen')->once()->andReturn(['estado' => 200, 'datos' => $this->resumen()]);
        $this->instance(ReservaService::class, $servicio);

        $pantalla = Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->call('cargarResumen')
            ->assertSee('Contacto de la reserva')
            ->assertSee('Enviaremos tus pasajes a')
            ->assertSee('ana@example.com')
            ->assertDontSee('booking-email')->assertDontSee('booking-phone')
            ->assertDontSee('Validar contacto')->assertDontSee('wire:island', false)
            ->call('continuar')->assertHasNoErrors()
            ->assertRedirect(route('checkout.payment', ['programacion_tramo_id' => 7335, 'reserva_id' => 81]));
        $this->assertFalse(method_exists(PasajerosReserva::class, 'guardarContacto'));
        $this->assertFalse(property_exists(PasajerosReserva::class, 'email'));
        $this->assertFalse(property_exists(PasajerosReserva::class, 'telefono'));
        $this->assertFalse(property_exists(PasajerosReserva::class, 'contactoValidado'));

    }

    public function test_continuar_sin_pasajeros_sigue_bloqueado(): void
    {
        $resumen = $this->resumen();
        $resumen['pasajeros'] = [];
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerResumen')->once()->andReturn(['estado' => 200, 'datos' => $resumen]);
        $this->instance(ReservaService::class, $servicio);
        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->call('cargarResumen')
            ->call('continuar')
            ->assertDispatched('error', mensaje: 'Selecciona al menos un pasajero para continuar.');
    }

    public function test_continuar_bloquea_un_infante_solo_con_o_sin_asiento(): void
    {
        foreach ([true, false] as $conAsiento) {
            $resumen = $this->resumen();
            $resumen['pasajeros'][0]['tipo_pasajero'] = 'infante';
            $resumen['pasajeros'][0]['con_asiento'] = $conAsiento;
            $servicio = Mockery::mock(ReservaService::class);
            $servicio->shouldReceive('obtenerResumen')->once()->andReturn(['estado' => 200, 'datos' => $resumen]);
            $this->instance(ReservaService::class, $servicio);

            Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->call('cargarResumen')
                ->call('continuar')
                ->assertDispatched('error', mensaje: 'Un infante no puede viajar solo. Selecciona un acompañante para continuar.')
                ->assertNotDispatched('error', mensaje: 'El siguiente paso de pago aún no está disponible.');
        }
    }

    public function test_continuar_permite_infante_acompanado_y_adulto_solo(): void
    {
        foreach ([['adulto'], ['infante', 'adulto']] as $tipos) {
            $resumen = $this->resumen();
            $resumen['pasajeros'] = array_map(function ($tipo) {
                return ['tipo_pasajero' => $tipo];
            }, $tipos);
            $servicio = Mockery::mock(ReservaService::class);
            $servicio->shouldReceive('obtenerResumen')->once()->andReturn(['estado' => 200, 'datos' => $resumen]);
            $this->instance(ReservaService::class, $servicio);

            Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->call('cargarResumen')
                ->call('continuar')
                ->assertRedirect(route('checkout.payment', ['programacion_tramo_id' => 7335, 'reserva_id' => 81]));
        }
    }

    public function test_continuar_exige_un_adulto_por_cada_infante_sin_asiento(): void
    {
        foreach ([[1, 2, 0, false], [2, 2, 0, true], [1, 1, 2, true], [0, 2, 0, false]] as [$adultos, $sinAsiento, $conAsiento, $permitido]) {
            $resumen = $this->resumen();
            $resumen['pasajeros'] = array_merge(
                array_fill(0, $adultos, ['tipo_pasajero' => 'adulto', 'con_asiento' => true]),
                array_fill(0, $sinAsiento, ['tipo_pasajero' => 'infante', 'con_asiento' => false]),
                array_fill(0, $conAsiento, ['tipo_pasajero' => 'infante', 'con_asiento' => true]),
                [['tipo_pasajero' => 'nino', 'con_asiento' => true]],
            );
            $servicio = Mockery::mock(ReservaService::class);
            $servicio->shouldReceive('obtenerResumen')->once()->andReturn(['estado' => 200, 'datos' => $resumen]);
            $this->instance(ReservaService::class, $servicio);

            $pantalla = Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])
                ->call('cargarResumen')
                ->call('continuar');

            if ($permitido) {
                $pantalla->assertRedirect(route('checkout.payment', ['programacion_tramo_id' => 7335, 'reserva_id' => 81]));
            } else {
                $pantalla->assertNoRedirect()
                    ->assertDispatched('error', mensaje: 'Cada infante sin asiento debe viajar acompañado de un adulto que lo lleve en piernas o brazos. Selecciona un adulto por cada infante sin asiento para continuar.');
            }
        }
    }

    public function test_continuar_sigue_comprobando_vigencia_de_reserva(): void
    {
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerResumen')->once()->andReturn(['estado' => 200, 'datos' => $this->resumen()]);
        $this->instance(ReservaService::class, $servicio);
        $pantalla = Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->call('cargarResumen');
        DB::table('reservas')->where('id', 81)->update(['fecha_expiracion' => now()->subMinute()]);
        $pantalla->call('continuar')->assertRedirect(route('trip', ['programacion_tramo_id' => 7335]));
    }
    public function test_cupon_aplica_repite_reemplaza_y_conserva_resumen_si_codigo_es_invalido(): void
    {
        $resumen = $this->resumen();
        $primero = $resumen;
        $primero['cupon'] = ['codigo' => 'TEST', 'descuento' => ['usd' => '2.00', 'bs' => '1711.32']];
        $primero['precios']['descuento_aplicado'] = ['usd' => '2.00', 'bs' => '1711.32'];
        $primero['precios']['monto_total'] = ['usd' => '16.25', 'bs' => '13904.47'];
        $segundo = $primero;
        $segundo['cupon']['codigo'] = 'OTRO';
        $segundo['precios']['monto_total'] = ['usd' => '15.25', 'bs' => '13048.81'];

        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerResumen')->once()->with(81)->andReturn([
            'estado' => 200, 'datos' => $resumen,
        ]);
        $this->instance(ReservaService::class, $servicio);
        $cupones = Mockery::mock(\App\Services\CuponService::class);
        $cupones->shouldReceive('aplicar')->twice()->with(81, 'TEST')->andReturn([
            'estado' => 200, 'datos' => $primero,
        ]);
        $cupones->shouldReceive('aplicar')->once()->with(81, 'OTRO')->andReturn([
            'estado' => 200, 'datos' => $segundo,
        ]);
        $cupones->shouldReceive('aplicar')->once()->with(81, 'INVALIDO')->andReturn([
            'estado' => 422, 'datos' => [], 'mensaje' => 'No fue posible aplicar el cupón.', 'errores' => ['Código inválido.'],
        ]);
        $this->instance(\App\Services\CuponService::class, $cupones);

        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->call('cargarResumen')
            ->set('codigoCupon', ' t e s t ')->call('aplicarCupon')
            ->assertSet('reserva', $primero)->assertSet('reserva.cupon.codigo', 'TEST')
            ->assertDispatched('reserva-pasajeros-actualizados')
            ->call('aplicarCupon')->assertSet('reserva', $primero)
            ->set('codigoCupon', 'OTRO')->call('aplicarCupon')
            ->assertSet('reserva', $segundo)->assertSet('reserva.cupon.codigo', 'OTRO')
            ->set('codigoCupon', 'INVALIDO')->call('aplicarCupon')
            ->assertHasErrors('codigoCupon')->assertSee('Código inválido.')
            ->assertSet('reserva', $segundo)->assertSet('reserva.cupon.codigo', 'OTRO');
    }

    public function test_cupon_valida_codigo_antes_de_consumir_api(): void
    {
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerResumen')->once()->andReturn(['estado' => 200, 'datos' => $this->resumen()]);
        $this->instance(ReservaService::class, $servicio);
        $this->instance(\App\Services\CuponService::class, Mockery::mock(\App\Services\CuponService::class)->shouldNotReceive('aplicar')->getMock());

        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->call('cargarResumen')
            ->set('codigoCupon', ' ')->call('aplicarCupon')->assertHasErrors(['codigoCupon' => 'required'])
            ->set('codigoCupon', str_repeat('A', 256))->call('aplicarCupon')->assertHasErrors(['codigoCupon' => 'max']);
    }

    public function test_cupon_del_resumen_se_muestra_al_cargar_sin_estado_local(): void
    {
        $resumen = $this->resumen();
        $resumen['cupon'] = ['codigo' => 'API-TEST', 'descuento' => ['usd' => '2.00', 'bs' => '1711.32']];
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerResumen')->once()->andReturn(['estado' => 200, 'datos' => $resumen]);
        $this->instance(ReservaService::class, $servicio);

        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->call('cargarResumen')
            ->assertSet('codigoCupon', '')
            ->assertSet('reserva.cupon.codigo', 'API-TEST')
            ->assertSee('API-TEST')
            ->assertSee('Remover cupón API-TEST')
            ->assertDontSee('Escribe el código');
    }

    public function test_remover_cupon_conserva_estado_si_rechaza_y_limpia_al_remover_y_repetir(): void
    {
        $resumen = $this->resumen();
        $conCupon = $resumen;
        $conCupon['cupon'] = ['codigo' => 'TEST', 'descuento' => ['usd' => '2.00', 'bs' => '1711.32']];
        $conCupon['precios']['descuento_aplicado'] = ['usd' => '2.00', 'bs' => '1711.32'];
        $conCupon['precios']['monto_total'] = ['usd' => '16.25', 'bs' => '13904.47'];
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerResumen')->once()->andReturn(['estado' => 200, 'datos' => $resumen]);
        $this->instance(ReservaService::class, $servicio);
        $cupones = Mockery::mock(\App\Services\CuponService::class);
        $cupones->shouldReceive('aplicar')->once()->with(81, 'TEST')->andReturn(['estado' => 200, 'datos' => $conCupon]);
        $cupones->shouldReceive('remover')->with(81)->once()->ordered()->andReturn([
            'estado' => 422, 'datos' => [], 'mensaje' => 'La reserva no es editable.', 'errores' => ['La reserva no es editable.'],
        ]);
        $cupones->shouldReceive('remover')->with(81)->twice()->ordered()->andReturn(['estado' => 200, 'datos' => $resumen]);
        $this->instance(\App\Services\CuponService::class, $cupones);

        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->call('cargarResumen')
            ->set('codigoCupon', 'TEST')->call('aplicarCupon')
            ->call('removerCupon')->assertHasErrors('codigoCupon')
            ->assertSet('reserva', $conCupon)->assertSet('reserva.cupon.codigo', 'TEST')->assertSet('codigoCupon', 'TEST')
            ->call('removerCupon')->assertHasNoErrors()
            ->assertSet('reserva', $resumen)->assertSet('reserva.cupon', null)->assertSet('codigoCupon', '')
            ->assertDispatched('reserva-pasajeros-actualizados')->assertDontSee('Remover cupón')
            ->call('removerCupon')->assertSet('reserva', $resumen)->assertSet('reserva.cupon', null);
    }

    public function test_zero_availability_blocks_additions_but_allows_removal_and_resync(): void
    {
        Livewire::test(PasajerosLista::class, ['tarifaId' => 7335, 'reservaId' => 81, 'cuposDisponibles' => 0])
            ->call('seleccionarPasajero', 12)
            ->assertSet('seleccionados', [])
            ->assertSet('viajeroProcesando', null)
            ->assertNotDispatched('agregar-pasajero')
            ->assertDispatched('error')
            ->call('sincronizarPasajeros', 81, [['viajero_id' => 12]], 0)
            ->call('seleccionarPasajero', 12)
            ->assertDispatched('remover-pasajero', viajeroId: 12)
            ->call('sincronizarPasajeros', 81, [], 1)
            ->assertSet('cuposDisponibles', 1)
            ->call('seleccionarPasajero', 12)
            ->assertDispatched('agregar-pasajero', fn ($evento, $datos) => $datos === ['viajeroId' => 12]);
    }

    public function test_parent_does_not_send_an_addition_with_zero_availability(): void
    {
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerResumen')->andReturn([
            'estado' => 200,
            'datos' => $this->resumen() + ['cupos_disponibles' => 0],
        ]);
        $this->app->instance(ReservaService::class, $servicio);
        $pasajeros = Mockery::mock(PasajeroService::class);
        $pasajeros->shouldNotReceive('agregarViajero');
        $this->app->instance(PasajeroService::class, $pasajeros);

        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->call('cargarResumen')
            ->assertSee('Sin cupos disponibles')
            ->call('agregarPasajero', 12)
            ->assertDispatched('pasajero-seleccion-fallida', viajeroId: 12)
            ->assertDispatched('error');
    }

    public function test_summary_distinguishes_passengers_with_and_without_a_seat(): void
    {
        $resumen = $this->resumen();
        $resumen['cantidad_pasajeros'] = 2;
        $resumen['pasajeros'] = [
            ['viajero_id' => 12, 'pasaje_id' => 456, 'numero_asiento' => 1],
            ['viajero_id' => 13, 'pasaje_id' => 457, 'numero_asiento' => null],
        ];
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerResumen')->andReturn(['estado' => 200, 'datos' => $resumen]);
        $this->app->instance(ReservaService::class, $servicio);

        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->call('cargarResumen')
            ->assertSee('Pasajes')
            ->assertSee('2 (1 con asiento)')
            ->assertSee('18.25 USD');
    }

    public function test_back_empties_before_redirecting_and_stays_on_failure(): void
    {
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerResumen')->andReturn(['estado' => 200, 'datos' => $this->resumen()]);
        $servicio->shouldReceive('vaciar')->with(81, 7335)->once()->andReturn(['estado' => 503, 'datos' => []]);
        $servicio->shouldReceive('vaciar')->with(81, 7335)->once()->andReturn([
            'estado' => 200,
            'datos' => $this->resumen() + ['estado_pago' => 4],
        ]);
        $this->app->instance(ReservaService::class, $servicio);

        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->call('cargarResumen')
            ->call('vaciarReserva')
            ->assertDispatched('error')
            ->assertNoRedirect()
            ->call('vaciarReserva')
            ->assertRedirect(route('results', ['origen' => 'Anaco', 'destino' => 'El Tigre', 'fecha' => '2026-10-14']));
    }

    public function test_local_payload_can_save_a_traveler_and_is_validated_on_the_server(): void
    {
        $pantalla = Livewire::test(PasajerosLista::class, ['tarifaId' => 7335, 'reservaId' => 81]);
        $pantalla->call('guardarPasajero', [
            'nombre' => 'Maria',
            'apellido' => '',
            'tipo' => 'adulto',
            'tipoDocumento' => '1',
            'documento' => '12345678',
            'fechaNacimiento' => '1990-01-01',
            'conAsiento' => true,
        ], null)->assertHasErrors('formulario.apellido');

        $pantalla->call('guardarPasajero', [
            'nombre' => 'Maria',
            'apellido' => 'Perez',
            'tipo' => 'adulto',
            'tipoDocumento' => '1',
            'documento' => '12345678',
            'fechaNacimiento' => '1990-01-01',
            'conAsiento' => true,
        ], null)->assertHasNoErrors();
        $this->assertDatabaseHas('viajeros', ['nombre' => 'Maria', 'apellido' => 'Perez', 'usuario_id' => 1]);
    }
    public function test_selection_reverts_both_add_and_remove_and_syncs_confirmed_summary(): void
    {
        Livewire::test(PasajerosLista::class, ['tarifaId' => 7335, 'reservaId' => 81])
            ->call('seleccionarPasajero', 12)
            ->assertSet('viajeroProcesando', 12)
            ->call('revertirSeleccion', 12, false)
            ->assertSet('seleccionados', [])
            ->assertSet('viajeroProcesando', null)
            ->call('revertirSeleccion', 12, true)
            ->assertSet('seleccionados', [12])
            ->call('sincronizarPasajeros', 81, [])
            ->assertSet('seleccionados', [])
            ->call('sincronizarPasajeros', 99, [['viajero_id' => 12]])
            ->assertSet('seleccionados', [])
            ->call('sincronizarPasajeros', 81, [['viajero_id' => 12]])
            ->assertSet('seleccionados', [12]);
    }

    public function test_infant_can_be_saved_without_document_or_form_seat_selector(): void
    {
        Livewire::test(PasajerosLista::class, ['tarifaId' => 7335, 'reservaId' => 81])
            ->call('agregarPasajero')
            ->set('formulario.tipo', 'infante')
            ->assertDontSee('Asiento del infante')
            ->set('formulario.tipoDocumento', '')
            ->set('formulario.nombre', 'Bebe')
            ->set('formulario.apellido', 'Perez')
            ->set('formulario.fechaNacimiento', now()->subYear()->toDateString())
            ->call('guardarPasajero')
            ->assertHasNoErrors();
        $this->assertDatabaseHas('viajeros', ['nombre' => 'Bebe', 'tipo_pasajero' => 'infante', 'documento_identidad' => null]);
    }

    public function test_adult_always_gets_a_seat_even_if_client_sends_false(): void
    {
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerResumen')->andReturn(['estado' => 200, 'datos' => $this->resumen()]);
        $this->app->instance(ReservaService::class, $servicio);
        $pasajeros = Mockery::mock(PasajeroService::class);
        $pasajeros->shouldReceive('agregarViajero')->with(81, 12, true)->once()
            ->andReturn(['estado' => 200, 'datos' => $this->resumen()]);
        $this->app->instance(PasajeroService::class, $pasajeros);
        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->call('cargarResumen')
            ->call('agregarPasajero', 12, false)
            ->assertDispatched('reserva-pasajeros-actualizados');
    }

    public function test_registered_passenger_must_be_removed_before_editing(): void
    {
        Livewire::test(PasajerosLista::class, [
            'tarifaId' => 7335,
            'reservaId' => 81,
            'pasajerosReserva' => [['viajero_id' => 12]],
        ])
            ->call('editarPasajero', 12)
            ->assertSet('modalAbierto', false)
            ->assertDispatched('error')
            ->call('sincronizarPasajeros', 81, [])
            ->call('editarPasajero', 12)
            ->assertSet('modalAbierto', true);
    }

    public function test_failed_summary_can_be_retried(): void
    {
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerResumen')->once()->andReturn(['estado' => 503, 'datos' => []]);
        $servicio->shouldReceive('obtenerResumen')->once()->andReturn(['estado' => 200, 'datos' => $this->resumen()]);
        $this->app->instance(ReservaService::class, $servicio);

        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->call('cargarResumen')
            ->assertSee('Reintentar')
            ->assertSet('reserva', [])
            ->call('cargarResumen')
            ->assertSet('errorResumen', '')
            ->assertSee('18.25 USD')
            ->assertDispatched('reserva-pasajeros-actualizados');
    }

    public function test_failed_remove_tells_list_to_restore_checkbox(): void
    {
        $servicio = Mockery::mock(ReservaService::class);
        $servicio->shouldReceive('obtenerResumen')->andReturn(['estado' => 200, 'datos' => $this->resumen()]);
        $this->app->instance(ReservaService::class, $servicio);
        $pasajeros = Mockery::mock(PasajeroService::class);
        $pasajeros->shouldReceive('removerViajero')->with(81, 456)->once()
            ->andReturn(['estado' => 503, 'datos' => [], 'mensaje' => 'Intenta nuevamente.']);
        $this->app->instance(PasajeroService::class, $pasajeros);

        Livewire::test(PasajerosReserva::class, ['programacion_tramo_id' => 7335, 'reserva_id' => 81])->call('cargarResumen')
            ->call('removerPasajero', 12)
            ->assertDispatched('pasajero-seleccion-fallida', viajeroId: 12, seleccionado: true);
    }
}
