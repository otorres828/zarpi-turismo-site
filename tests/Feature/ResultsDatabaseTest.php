<?php

namespace Tests\Feature;

use App\Livewire\Viajes\Resultados;
use App\Livewire\Components\SearchForm;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class ResultsDatabaseTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo(\Carbon\Carbon::parse('2026-10-12 12:00:00'));

        \Illuminate\Support\Facades\Http::preventStrayRequests();
        \Illuminate\Support\Facades\Http::fake(function ($request) {
            $viajes = $request['origen'] === 'Caracas' && $request['destino'] === 'Valencia' && $request['fecha'] === '2026-10-12' ? [[
                'id' => 1,
                'tarifa_id' => 1,
                'empresa' => 'Empresa de prueba',
                'precio_usd' => 25.5,
                'precio_formateado' => '25.50',
                'duracion' => '3h 30m',
                'duracion_minutos' => 210,
                'salida_minutos' => 1380,
                'horario_salida' => 'noche',
                'fecha_llegada' => '2026-10-13',
                'asientos_disponibles' => null,
                'cotizar' => [
                    'tarifa_id' => 1,
                    'empresa' => ['nombre' => 'Empresa de prueba'],
                    'origen' => ['nombre' => 'Terminal Caracas'],
                    'destino' => ['nombre' => 'Terminal Valencia'],
                    'salida' => '2026-10-12T23:00:00-04:00',
                    'llegada' => '2026-10-13T02:30:00-04:00',
                    'transporte' => ['tipo' => 'autobus', 'tipo_asiento' => 'Ejecutivo', 'amenidades' => []],
                    'cupos_disponibles' => 32,
                    'precios' => ['monto_pasajes' => ['usd' => '25.50', 'bs' => '22358.15'], 'monto_total' => ['usd' => '25.50', 'bs' => '22358.15']],
                ],
            ]] : [];
            return \Illuminate\Support\Facades\Http::response(['data' => $viajes]);
        });
        foreach ([
            'estados' => ['nombre'],
            'empresas' => ['nombre', 'estatus'],
            'viajes' => ['empresa_id', 'estatus'],
            'transportes' => ['tipo_transporte', 'tipo_asiento', 'estatus'],
            'programaciones' => ['viaje_id', 'transporte_id', 'estatus'],
            'terminales' => ['estado_id', 'nombre', 'direccion', 'estatus'],
            'amenidades' => ['nombre', 'icono'],
            'amenidad_transporte' => ['transporte_id', 'amenidad_id'],
            'programacion_tramo_precios' => ['programacion_id', 'origen_terminal_id', 'destino_terminal_id', 'fecha_salida', 'hora_salida', 'fecha_llegada', 'hora_llegada', 'precio'],
        ] as $name => $columns) {
            Schema::create($name, function (Blueprint $table) use ($columns) {
                $table->id();
                foreach ($columns as $column) {
                    $table->string($column)->nullable();
                }
                $table->timestamps();
            });
        }

        DB::table('estados')->insert(['id' => 1, 'nombre' => 'Distrito Capital']);
        DB::table('empresas')->insert(['id' => 1, 'nombre' => 'Empresa de prueba', 'estatus' => 1]);
        DB::table('viajes')->insert(['id' => 1, 'empresa_id' => 1, 'estatus' => 2]);
        DB::table('transportes')->insert(['id' => 1, 'tipo_transporte' => 'autobus', 'tipo_asiento' => 'Ejecutivo reclinable', 'estatus' => 2]);
        DB::table('programaciones')->insert(['id' => 1, 'viaje_id' => 1, 'transporte_id' => 1, 'estatus' => 1]);
        DB::table('terminales')->insert([
            ['id' => 1, 'estado_id' => 1, 'nombre' => 'Terminal Caracas', 'direccion' => 'Centro', 'estatus' => 1],
            ['id' => 2, 'estado_id' => 1, 'nombre' => 'Terminal Valencia', 'direccion' => 'Centro', 'estatus' => 1],
        ]);
        DB::table('programacion_tramo_precios')->insert([
            'id' => 1,
            'programacion_id' => 1,
            'origen_terminal_id' => 1,
            'destino_terminal_id' => 2,
            'fecha_salida' => '2026-10-12',
            'hora_salida' => '23:00:00',
            'fecha_llegada' => '2026-10-13',
            'hora_llegada' => '02:30:00',
            'precio' => '25.50',
        ]);
    }

    protected function tearDown(): void
    {
        foreach (['programacion_tramo_precios', 'amenidad_transporte', 'amenidades', 'terminales', 'programaciones', 'transportes', 'viajes', 'empresas', 'estados'] as $name) {
            Schema::dropIfExists($name);
        }
        $this->travelBack();
        parent::tearDown();
    }

    public function test_matching_segments_preserve_real_price_and_midnight_arrival(): void
    {
        Livewire::withQueryParams(['origen' => 'Caracas', 'destino' => 'Valencia', 'fecha' => '2026-10-12'])
            ->test(Resultados::class)
            ->assertSet('trips', [])
            ->assertSet('resultadosCargados', false)
            ->assertSee('Buscando viajes disponibles…')
            ->tap(function () { \Illuminate\Support\Facades\Http::assertNothingSent(); })
            ->call('cargarResultados')
            ->assertSet('resultadosCargados', true)
            ->assertSee('Empresa de prueba')
            ->assertSee('11:00 PM')
            ->assertSee('25.50')
            ->assertSet('trips', function ($data) {
                return count($data) === 1
                    && $data[0]['precio_usd'] === 25.5
                    && $data[0]['duracion'] === '3h 30m'
                    && $data[0]['fecha_llegada'] === '2026-10-13'
                    && $data[0]['empresa'] === 'Empresa de prueba';
            })
            ->call('$refresh')
            ->tap(function () { \Illuminate\Support\Facades\Http::assertSentCount(1); })
            ->set('fecha', '2026-10-13')->call('cargarResultados')
            ->assertSet('trips', function ($data) {
                return $data === [];
            });
    }

    public function test_edit_search_initializes_the_selected_result_terminals(): void
    {
        Livewire::test(SearchForm::class, [
            'origen' => 'Terminal Caracas',
            'destino' => 'Terminal Valencia',
            'fecha' => '2026-10-12',
        ])
            ->assertSet('origen', 'Terminal Caracas')
            ->assertSet('destino', 'Terminal Valencia')
            ->assertSet('origenTerminalId', 1)
            ->assertSet('destinoTerminalId', 2)
            ->assertSet('fecha', '2026-10-12');
    }

    public function test_hero_redirects_with_all_seven_search_parameters(): void
    {
        Livewire::test(SearchForm::class)
            ->set('origen', 'Caracas')->call('buscarTerminalOrigen')->call('selectTerminalOrigen', 1)
            ->call('selectTerminalDestino', 2)
            ->set('fecha', '2026-10-12')->call('search')
            ->assertRedirect(route('results', [
                'origen' => 'Terminal Caracas',
                'destino' => 'Terminal Valencia',
                'fecha' => '2026-10-12',
                'minUsd' => 10,
                'maxUsd' => 100,
                'sort' => 'barato',
                'transporte' => 'autobus',
            ]));
    }

    public function test_service_can_be_used_without_a_livewire_component(): void
    {
        $servicio = app(\App\Services\ResultadosService::class);

        $results = $servicio->obtenerResultados('Caracas', 'Valencia', '2026-10-12');
        $this->assertCount(1, $results);
        $this->assertSame('3h 30m', $results[0]['duracion']);
        $this->assertSame(25.5, $results[0]['precio_usd']);
        $this->assertSame(210, $results[0]['duracion_minutos']);
        $this->assertSame(1380, $results[0]['salida_minutos']);
        $this->assertSame('noche', $results[0]['horario_salida']);
        $this->assertSame('25.50', $results[0]['precio_formateado']);
        $this->assertSame([], $servicio->obtenerResultados('Caracas', 'Valencia', 'fecha inválida'));
    }

    public function test_query_string_populates_all_seven_properties(): void
    {
        Livewire::withQueryParams([
            'origen' => 'Caracas',
            'destino' => 'Valencia',
            'fecha' => '2026-10-12',
            'minUsd' => '15',
            'maxUsd' => '80',
            'sort' => 'rapido',
            'transporte' => 'carro',
        ])->test(Resultados::class)
            ->assertSet('origen', 'Caracas')
            ->assertSet('destino', 'Valencia')
            ->assertSet('fecha', '2026-10-12')
            ->assertSet('minUsd', '15')
            ->assertSet('maxUsd', '80')
            ->assertSet('sort', 'rapido')
            ->assertSet('transporte', 'carro');
    }
}
