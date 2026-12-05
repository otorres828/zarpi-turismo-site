<?php

namespace Tests\Feature;

use App\Livewire\Components\SearchForm;
use App\Models\Terminal;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class TerminalSearchTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Http::preventStrayRequests();

        Schema::create('programacion_tramo_precios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('origen_terminal_id');
            $table->unsignedBigInteger('destino_terminal_id');
            $table->date('fecha_salida')->nullable();
            $table->time('hora_salida')->nullable();
        });

        \Illuminate\Support\Facades\DB::table('programacion_tramo_precios')->insert([
            ['origen_terminal_id' => 12, 'destino_terminal_id' => 24, 'fecha_salida' => now()->addDay()->toDateString(), 'hora_salida' => '08:00:00'],
            ['origen_terminal_id' => 12, 'destino_terminal_id' => 24, 'fecha_salida' => now()->addDay()->toDateString(), 'hora_salida' => '10:00:00'],
        ]);

        Schema::create('estados', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
        });

        Schema::create('terminales', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('estado_id');
            $table->string('nombre');
            $table->string('direccion');
            $table->integer('estatus');
        });

        \Illuminate\Support\Facades\DB::table('estados')->insert([
            ['id' => 1, 'nombre' => 'Distrito Capital'],
            ['id' => 2, 'nombre' => 'Carabobo'],
        ]);

        \Illuminate\Support\Facades\DB::table('terminales')->insert([
            ['id' => 12, 'estado_id' => 1, 'nombre' => 'Terminal Caracas', 'direccion' => 'La Bandera', 'estatus' => 1],
            ['id' => 24, 'estado_id' => 2, 'nombre' => 'Terminal Valencia', 'direccion' => 'Big Low', 'estatus' => 1],
            ['id' => 30, 'estado_id' => 1, 'nombre' => 'Terminal Caracas inactivo', 'direccion' => 'Centro', 'estatus' => 2],
        ]);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('terminales');
        Schema::dropIfExists('programacion_tramo_precios');
        Schema::dropIfExists('estados');
        parent::tearDown();
    }

    public function test_name_address_and_state_return_only_active_matches(): void
    {
        $this->assertSame([12], \App\Models\ProgramacionTramoPrecio::searchOrigenHero('Caracas')->modelKeys());
        $this->assertSame([12], \App\Models\ProgramacionTramoPrecio::searchOrigenHero('Bandera')->modelKeys());
        $this->assertSame([24], \App\Models\ProgramacionTramoPrecio::searchDestinoHero(12, 'Carabobo')->modelKeys());
        $this->assertSame([], \App\Models\ProgramacionTramoPrecio::searchOrigenHero('%')->modelKeys());
        $this->assertSame([], \App\Models\ProgramacionTramoPrecio::searchDestinoHero(12, 'Caracas')->modelKeys());
    }

    public function test_autocomplete_uses_local_models_and_selection_cannot_invent_ids(): void
    {
        $component = Livewire::test(SearchForm::class)
            ->set('origen', 'C')
            ->call('buscarTerminalOrigen')
            ->assertSet('origenOptions', [])
            ->set('origen', 'Caracas')
            ->call('buscarTerminalOrigen')
            ->assertSee('Terminal Caracas')
            ->assertDontSee('Terminal Caracas inactivo')
            ->call('selectTerminalOrigen', 999)
            ->assertSet('origenTerminalId', null)
            ->call('selectTerminalOrigen', 12)
            ->assertSet('origenTerminalId', 12)
            ->assertCount('destinoOptions', 1)
            ->set('destino', 'Va')
            ->call('selectTerminalDestino')
            ->assertSee('Terminal Valencia')
            ->call('selectTerminalDestino', 24)
            ->assertSet('destinoTerminalId', 24);

        $component->set('origen', '')
            ->call('buscarTerminalOrigen')
            ->assertSet('origenTerminalId', null)
            ->assertSet('destinoTerminalId', null)
            ->assertSet('destino', '');

        Http::assertNothingSent();
    }

    public function test_empty_matches_and_unselected_text_do_not_allow_search(): void
    {
        Livewire::test(SearchForm::class)
            ->set('origen', 'No existe')
            ->call('buscarTerminalOrigen')
            ->assertSet('origenOptions', [])
            ->set('fecha', today()->toDateString())
            ->call('search')
            ->assertHasErrors(['origenTerminalId', 'destinoTerminalId'])
            ->assertHasNoErrors('fecha');
    }

    public function test_origins_and_destinations_are_taken_only_from_matching_segments(): void
    {
        $this->assertSame([12], \App\Models\ProgramacionTramoPrecio::searchOrigenHero('Caracas')->modelKeys());
        $this->assertSame([], \App\Models\ProgramacionTramoPrecio::searchOrigenHero('Valencia')->modelKeys());
        $this->assertSame([24], \App\Models\ProgramacionTramoPrecio::searchDestinoHero(12)->modelKeys());
        $this->assertSame([], \App\Models\ProgramacionTramoPrecio::searchDestinoHero(24)->modelKeys());
        $this->assertSame([], \App\Models\ProgramacionTramoPrecio::searchDestinoHero(12, 'Caracas')->modelKeys());
    }

    public function test_departure_must_be_strictly_after_now_including_midnight(): void
    {
        $this->travelTo(\Carbon\Carbon::parse('2026-10-12 23:59:00'));

        try {
            foreach ([
                ['2026-10-11', '23:59:59', false],
                ['2026-10-12', '23:58:59', false],
                ['2026-10-12', '23:59:00', false],
                ['2026-10-12', '23:59:01', true],
                ['2026-10-13', '00:00:00', true],
                ['2026-10-13', null, false],
                [null, '08:00:00', false],
            ] as [$fecha, $hora, $visible]) {
                \Illuminate\Support\Facades\DB::table('programacion_tramo_precios')->update([
                    'fecha_salida' => $fecha,
                    'hora_salida' => $hora,
                ]);

                $this->assertSame($visible ? [12] : [], \App\Models\ProgramacionTramoPrecio::searchOrigenHero('Caracas')->modelKeys());
                $this->assertSame($visible ? [24] : [], \App\Models\ProgramacionTramoPrecio::searchDestinoHero(12)->modelKeys());
            }
        } finally {
            $this->travelBack();
        }
    }
}
