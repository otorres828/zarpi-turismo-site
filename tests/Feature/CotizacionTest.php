<?php

namespace Tests\Feature;

use App\Livewire\Viajes\DetalleViaje;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class CotizacionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['services.api.base_url' => 'https://cms.example/api/']);
        Http::preventStrayRequests();
    }

    protected function datos(): array
    {
        return [
            'tarifa_id' => 17,
            'programacion_id' => 99,
            'empresa' => ['id' => 1, 'nombre' => 'Empresa API'],
            'origen' => ['id' => 2, 'nombre' => 'Terminal Anaco', 'latitud' => '9.43', 'longitud' => '-64.46'],
            'destino' => ['id' => 3, 'nombre' => 'Terminal Barcelona', 'latitud' => '10.13', 'longitud' => '-64.70'],
            'salida' => '2026-10-15T23:00:00-04:00',
            'llegada' => '2026-10-16T02:30:00-04:00',
            'transporte' => ['tipo' => 'autobus', 'modelo' => 'Modelo API', 'tipo_asiento' => 'Ejecutivo', 'amenidades' => [['nombre' => 'Wifi', 'icono' => 'bi-wifi']]],
            'cupos_disponibles' => 7,
            'cantidad_pasajeros' => 1,
            'precios' => [
                'monto_pasajes' => ['usd' => '29.00', 'bs' => '1435.50'],
                'descuento_aplicado' => ['usd' => '0.00', 'bs' => '0.00'],
                'tasa_servicio' => ['usd' => '1.23', 'bs' => '60.8850'],
                'monto_total' => ['usd' => '30.23', 'bs' => '1496.3850'],
            ],
            'tipo_cambio' => ['id' => 4, 'valor_usd' => '49.50'],
        ];
    }

    public function test_logo_de_empresa_se_conserva_y_se_muestra_en_su_tarjeta(): void
    {
        $datos = $this->datos();
        $datos['empresa']['logo'] = 'https://cms.example/logos/empresa.png';
        $detalle = app(\App\Services\CotizacionService::class)->prepararDetalle($datos);
        $this->assertSame($datos['empresa']['logo'], $detalle['logo_empresa']);
        $this->blade('<x-viaje.transporte :detalle="$detalle" />', ['detalle' => $detalle])
            ->assertSee('https://cms.example/logos/empresa.png', false)
            ->assertSee('alt="Empresa API"', false);

        unset($datos['empresa']['logo']);
        $detalle = app(\App\Services\CotizacionService::class)->prepararDetalle($datos);
        $this->assertNull($detalle['logo_empresa']);
        $this->blade('<x-viaje.transporte :detalle="$detalle" />', ['detalle' => $detalle])
            ->assertSee('directions_bus')->assertDontSee('<img', false);
    }

    public function test_guest_is_prompted_to_login_when_continuing(): void
    {
        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::fake(['*' => Http::response(['data' => $this->datos()])]);

        Livewire::test(DetalleViaje::class, ['programacion_tramo_id' => 17])
            ->call('continuar')
            ->assertSet('mostrarLogin', true)
            ->assertSee('Debes iniciar sesión')
            ->assertSee('Correo electrónico');

        Http::assertSentCount(1);
    }

    public function test_edit_search_receives_terminals_and_date_from_the_quote(): void
    {
        Livewire::test(\App\Livewire\Components\SearchForm::class)
            ->dispatch('cotizacion-cargada',
                origen: 'Terminal Anaco',
                destino: 'Terminal El Tigre',
                fecha: '2026-10-14',
                origenId: 5,
                destinoId: 4,
            )
            ->assertSet('origen', 'Terminal Anaco')
            ->assertSet('destino', 'Terminal El Tigre')
            ->assertSet('fecha', '2026-10-14')
            ->assertSet('origenTerminalId', 5)
            ->assertSet('destinoTerminalId', 4);
    }

    public function test_loads_the_api_quote_without_local_database_queries_or_recalculation(): void
    {
        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::fake(['*' => Http::response(['data' => $this->datos()])]);
        DB::enableQueryLog();
        DB::flushQueryLog();

        $componente = Livewire::test(DetalleViaje::class, ['programacion_tramo_id' => 17])
            ->assertSet('tarifaId', 17)
            ->assertSet('cotizacion.programacion_id', 99)
            ->assertSet('cotizacion.precios.monto_total.bs', '1496.3850')
            ->assertSet('detalle.fecha_llegada', '2026-10-16')
            ->assertSet('detalle.coordenadas_origen', ['9.43', '-64.46'])
            ->assertSet('detalle.coordenadas_destino', ['10.13', '-64.70'])
            ->assertSee('Empresa API')
            ->assertSee('30.23')
            ->assertSee('1496.3850')
            ->assertSee('1435.50')
            ->assertSee('60.8850');

        $componente->call('$refresh');
        $this->assertSame([], DB::getQueryLog());
        DB::disableQueryLog();
        Http::assertSentCount(1);
        Http::assertSent(function ($peticion) {
            return $peticion->method() === 'GET'
                && $peticion->url() === 'https://cms.example/api/v1/tramos/17/cotizacion'
                && $peticion->hasHeader('Accept', 'application/json');
        });
    }

    public function test_errors_clear_the_previous_quote_and_retry_can_recover(): void
    {
        foreach ([404, 422, 429, 500] as $estado) {
            Http::swap(new \Illuminate\Http\Client\Factory());
            Http::fake(['*' => Http::sequence()
                ->push(['data' => $this->datos()])
                ->push(['message' => 'SQLSTATE secreto interno', 'errors' => ['tipo_cambio' => ['secreto interno']]], $estado)
                ->push(['data' => $this->datos()])]);

            Livewire::test(DetalleViaje::class, ['programacion_tramo_id' => 17])
                ->call('cargarCotizacion')
                ->assertSet('cotizacion', [])
                ->assertSet('detalle', [])
                ->assertSee('Reintentar')
                ->assertDontSee('SQLSTATE')
                ->assertDontSee('secreto interno')
                ->assertDontSee('30.23')
                ->call('cargarCotizacion')
                ->assertSet('errorCotizacion', '')
                ->assertSee('30.23');
        }
    }

    public function test_connection_failure_and_malformed_or_wrong_tariff_responses_are_safe(): void
    {
        Http::swap(new \Illuminate\Http\Client\Factory());
        Http::fake(['*' => Http::failedConnection()]);
        Livewire::test(DetalleViaje::class, ['programacion_tramo_id' => 17])
            ->assertSet('cotizacion', [])
            ->assertSee('Reintentar');

        foreach ([['data' => []], ['data' => array_replace($this->datos(), ['tarifa_id' => 99])], ['data' => array_replace($this->datos(), ['precios' => ['monto_total' => ['usd' => 30.23, 'bs' => '1496.3850']]])]] as $respuesta) {
            Http::swap(new \Illuminate\Http\Client\Factory());
            Http::fake(['*' => Http::response($respuesta)]);
            Livewire::test(DetalleViaje::class, ['programacion_tramo_id' => 17])
                ->assertSet('cotizacion', [])
                ->assertSee('Reintentar');
        }
    }
}
