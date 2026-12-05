<?php

namespace Tests\Feature;

use App\Livewire\Viajes\ConsultarViaje;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class ConsultarViajeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['services.api.base_url' => 'https://crm.test/api/']);
        Http::preventStrayRequests();
    }

    private function resumen(int $estado = 2): array
    {
        $qr = 'data:image/svg+xml;base64,'.base64_encode('<svg xmlns="http://www.w3.org/2000/svg"><rect width="10" height="10"/></svg>');

        return [
            'reserva_id' => 81,
            'tarifa_id' => 15,
            'codigo_referencia' => 'WEB-ABC1234567',
            'estado_pago' => $estado,
            'fecha_expiracion' => '2001-01-01T08:00:00-04:00',
            'cupos_disponibles' => 0,
            'empresa' => ['nombre' => 'Empresa ficticia', 'servicio' => 'Ejecutivo', 'icono_transporte' => 'directions_bus'],
            'terminales' => ['origen' => 'Terminal de origen', 'destino' => 'Terminal de destino'],
            'horarios' => ['hora_salida' => '08:00 AM', 'hora_llegada' => '10:00 AM', 'fecha_salida' => '2001-01-01', 'fecha_llegada' => '2001-01-01'],
            'pasajeros' => [
                ['nombre' => 'Pasajero', 'apellido' => 'Ficticio', 'tipo_pasajero' => 'adulto', 'con_asiento' => true, 'numero_asiento' => '04', 'qr' => $qr],
                ['nombre' => 'Infante', 'apellido' => 'Ficticio', 'tipo_pasajero' => 'infante', 'con_asiento' => false, 'numero_asiento' => null, 'qr' => null],
            ],
            'cupon' => ['codigo' => 'FICTICIO', 'descuento' => ['usd' => '3.00', 'bs' => '150.00']],
            'precios' => [
                'monto_pasajes' => ['usd' => '20.00', 'bs' => '1000.00'],
                'descuento_aplicado' => ['usd' => '3.00', 'bs' => '150.00'],
                'tasa_servicio' => ['usd' => '1.00', 'bs' => '50.00'],
                'monto_total' => ['usd' => '18.00', 'bs' => '900.00'],
            ],
            'tipo_cambio' => ['valor_usd' => '50.00'],
        ];
    }

    public function test_consulta_es_publica_sin_fecha_sesion_jwt_ni_peticion_inicial(): void
    {
        $pagina = $this->get(route('lookup'))->assertOk()->assertSee('Localizador de reserva')->assertSee('Consultar viaje')
            ->assertDontSee('Fecha de viaje')->assertDontSee('wire:model="date"', false);
        $this->assertStringContainsString('no-store', $pagina->headers->get('Cache-Control'));
        $this->assertFalse(auth('web')->check());
        Http::assertNothingSent();
    }

    public function test_codigo_se_normaliza_y_pagada_muestra_qr_original_de_cada_pasajero(): void
    {
        $resumen = $this->resumen();
        $resumen['pasajeros'][] = ['nombre' => 'Otro', 'apellido' => 'Pasajero', 'tipo_pasajero' => 'adulto', 'con_asiento' => true, 'numero_asiento' => '05', 'qr' => 'data:image/svg+xml;base64,'.base64_encode('<svg xmlns="http://www.w3.org/2000/svg"><circle r="2"/></svg>')];
        Http::fake(['*' => Http::response(['data' => $resumen], 200, ['Cache-Control' => 'no-store'])]);
        $pantalla = Livewire::test(ConsultarViaje::class)
            ->set('codigoReferencia', '  web-abc1234567  ')->call('consultar')
            ->assertSet('codigoReferencia', 'WEB-ABC1234567')
            ->assertHasNoErrors()->assertSee('Pagada')->assertSee('Empresa ficticia')
            ->assertSee('Sin asiento')->assertSee('Asiento 04')->assertSee('01/01/2001')
            ->assertSee('18.00 USD')->assertSee('900.00 Bs')->assertSee('FICTICIO')
            ->assertSee('alt="Código QR del pasaje de Pasajero Ficticio"', false)
            ->assertDontSee('Remover cupón')->assertDontSee('Aplicar cupón')->assertDontSee('Continuar')
            ->assertDontSee('Sin cupos disponibles')->assertDontSee('Ver detalles');
        foreach ([$resumen['pasajeros'][0]['qr'], $resumen['pasajeros'][2]['qr']] as $qr) {
            $this->assertSame(1, substr_count($pantalla->html(), 'src="'.$qr.'"'));
        }
        Http::assertSentCount(1);
        Http::assertSent(function ($peticion) {
            return $peticion->method() === 'GET'
                && $peticion->url() === 'https://crm.test/api/v1/reservas/viaje?codigo_referencia=WEB-ABC1234567'
                && $peticion->body() === '' && !$peticion->hasHeader('Authorization')
                && $peticion->hasHeader('Accept', 'application/json');
        });
    }

    public function test_estados_no_pagados_nunca_muestran_qr_aunque_vengan_en_la_respuesta(): void
    {
        $etiquetas = [1 => 'En proceso', 3 => 'Pendiente de verificación', 4 => 'Cancelada', 5 => 'Reprogramada', 6 => 'Reembolsada', 7 => 'Expirada / fallida'];
        $secuencia = Http::fakeSequence();
        foreach ($etiquetas as $estado => $etiqueta) {
            $secuencia->push(['data' => $this->resumen($estado)]);
        }
        foreach ($etiquetas as $estado => $etiqueta) {
            $pantalla = Livewire::test(ConsultarViaje::class)->set('codigoReferencia', 'WEB-ABC1234567')->call('consultar')
                ->assertSee($etiqueta)->assertDontSee('data:image/svg+xml;base64,', false)
                ->assertDontSee('Puedes consultar los códigos QR')->assertSee('Pasajero Ficticio');
            if ($estado === 3) $pantalla->assertSee('El pago está pendiente de revisión.');
        }
    }

    public function test_validacion_errores_y_nueva_busqueda_no_conservan_resultados_anteriores(): void
    {
        Http::fakeSequence()->push(['data' => $this->resumen()], 200)
            ->push([], 404)->push(['errors' => ['codigo_referencia' => ['Localizador inválido.']]], 422)
            ->push([], 500)->push(['data' => ['...'=>'descriptivo']], 200);
        $pantalla = Livewire::test(ConsultarViaje::class)
            ->call('consultar')->assertHasErrors('codigoReferencia')
            ->set('codigoReferencia', str_repeat('X', 256))->call('consultar')->assertHasErrors('codigoReferencia');
        Http::assertNothingSent();
        $pantalla->set('codigoReferencia', 'WEB-ABC1234567')->call('consultar')->assertSet('reserva.reserva_id', 81)
            ->set('codigoReferencia', 'INEXISTENTE')->call('consultar')->assertSet('reserva', [])
            ->assertSee('No encontramos una reserva con ese localizador. Revisa el código e inténtalo de nuevo')
            ->assertDontSee('Pasajero Ficticio')->assertDontSee('data:image/svg+xml;base64,', false)
            ->call('consultar')->assertHasErrors('codigoReferencia')->assertSee('Localizador inválido.')
            ->call('consultar')->assertSee('Puedes reintentar')->assertSet('reserva', [])
            ->call('consultar')->assertSee('No pudimos cargar los datos de la reserva')->assertSet('reserva', []);
        Http::assertSentCount(5);
    }

    public function test_429_respeta_retry_after_y_fallo_de_red_permite_reintento_manual(): void
    {
        Http::fake(['*' => Http::response([], 429, ['Retry-After' => '60'])]);
        $pantalla = Livewire::test(ConsultarViaje::class)->set('codigoReferencia', 'WEB-ABC1234567')->call('consultar')
            ->assertSee('demasiadas consultas');
        $pantalla->call('consultar')->assertSee('segundos antes de reintentar');
        Http::assertSentCount(1);
        Http::fake(['*' => Http::failedConnection()]);
        Livewire::test(ConsultarViaje::class)->set('codigoReferencia', 'WEB-ABC1234567')->call('consultar')
            ->assertSee('No pudimos consultar la reserva. Puedes reintentar.')->assertSet('reserva', []);
    }
}
