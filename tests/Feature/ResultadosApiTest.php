<?php

namespace Tests\Feature;

use App\Services\ResultadosService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ResultadosApiTest extends TestCase
{
    public function test_carga_diferida_conserva_error_y_permite_reintentar_sin_consultar_en_render(): void
    {
        $this->withoutVite();
        Http::preventStrayRequests();
        Http::fakeSequence()->push([], 500)->push(['data' => []], 200);

        $pantalla = \Livewire\Livewire::withQueryParams([
            'origen' => 'Anaco',
            'destino' => 'El Tigre',
            'fecha' => today()->toDateString(),
        ])->test(\App\Livewire\Viajes\Resultados::class);
        Http::assertNothingSent();
        $pantalla->call('cargarResultados')
            ->assertSet('errorResultados', true)
            ->assertSet('resultadosCargados', true)
            ->assertHasErrors('resultados')
            ->assertSee('Reintentar')
            ->call('cargarResultados')
            ->assertSet('errorResultados', false)
            ->assertSet('trips', [])
            ->assertHasNoErrors('resultados')
            ->call('$refresh');
        Http::assertSentCount(2);
    }

    public function test_consume_resultados_con_cotizacion_y_enlace_del_sitio(): void
    {
        config(['services.api.base_url' => 'https://crm.test/api']);
        Http::preventStrayRequests();
        Http::fake(['*' => Http::response(['data' => [[
            'cotizar' => [
                    'tarifa_id' => 7335,
                    'empresa' => ['nombre' => 'Empresa de prueba'],
                    'origen' => ['nombre' => 'Terminal Caracas'],
                    'destino' => ['nombre' => 'Terminal Valencia'],
                    'salida' => '2026-10-12T23:00:00-04:00',
                    'llegada' => '2026-10-13T02:30:00-04:00',
                    'transporte' => ['tipo' => 'autobus', 'tipo_asiento' => 'Ejecutivo', 'amenidades' => []],
                    'cupos_disponibles' => 0,
                    'precios' => ['monto_pasajes' => ['usd' => '25.50', 'bs' => '22358.15']],
                ],
        ]]])]);

        $viajes = app(ResultadosService::class)->obtenerResultados('Anaco', 'El Tigre', today()->toDateString());

        $this->assertSame(route('trip', ['programacion_tramo_id' => 7335]), $viajes[0]['url_detalle']);
        $this->assertTrue($viajes[0]['agotado']);
        $this->assertSame(0, $viajes[0]['cotizar']['cupos_disponibles']);
        Http::assertSentCount(1);
        Http::assertSent(function ($solicitud) {
            return str_contains($solicitud->url(), '/v1/resultados?')
                && $solicitud['origen'] === 'Anaco'
                && $solicitud['destino'] === 'El Tigre'
                && $solicitud['fecha'] === today()->toDateString();
        });
    }

    public function test_fallo_del_crm_no_se_presenta_como_busqueda_exitosa(): void
    {
        Http::fake(['*' => Http::response([], 500)]);
        $this->expectException(\RuntimeException::class);
        app(ResultadosService::class)->obtenerResultados('Anaco', 'El Tigre', today()->toDateString());
    }
}
