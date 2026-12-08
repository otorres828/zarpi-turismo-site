<?php

namespace Tests\Feature;

use App\Livewire\Programaciones\DetalleViaje;
use App\Livewire\Programaciones\Viajeros;
use App\Livewire\Viajes\Resultados;
use App\Services\CotizacionService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\Fixtures\CatalogoTuristico;
use Tests\TestCase;

class SeleccionSalidaTest extends TestCase
{
    use CatalogoTuristico;

    private const RUTA = '/agencia/2/programaciones/7';

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepararCatalogo();
    }

    public function test_catalogo_y_detalle_muestran_las_mismas_ofertas_publicadas(): void
    {
        $slug = '/agencia/2/programaciones/mochima-7';
        foreach (['/', '/resultados'] as $ruta) {
            $pagina = $this->get($ruta)->assertOk()->assertSee($slug.'?opcion=14', false)
                ->assertSee($slug.'?opcion=24', false)->assertSee('programaciones/2/individual.jpg', false)
                ->assertSee('programaciones/2/pareja.jpg', false);
            $this->assertSame(2, substr_count($pagina->getContent(), 'class="offer-card"'));
        }
        $this->get('/resultados?precioHasta=150')->assertOk()->assertSee('individual.jpg')->assertDontSee('pareja.jpg');
        $this->get($slug.'?opcion=24')->assertOk()->assertSee('role="tablist"', false)->assertSee('destinos/2/banner.jpg')
            ->assertSee('03/01/2027 08:30 AM')->assertSee('05/01/2027 05:45 PM')
            ->assertSee('USD 250.00')->assertSee('2 personas incluidas');
        $this->get($slug.'/paquetes/24')->assertNotFound();
        Http::assertNothingSent();
    }

    public function test_pagina_por_oferta_y_reconsulta_los_filtros(): void
    {
        for ($i = 1; $i <= 8; $i++) {
            DB::table('programacion_paquetes')->insert(['programacion_id' => 7, 'paquete_id' => 4, 'precio' => 300 + $i]);
        }
        Livewire::withQueryParams(['pagina' => 2])->test(Resultados::class)
            ->assertViewHas('totalResultados', 10)->assertViewHas('resultados', fn ($cards) => count($cards) === 4)
            ->set('precioHasta', '150')->assertSet('pagina', 1)->assertViewHas('totalResultados', 1)
            ->set('categoriasSeleccionadas', ['cultural'])->assertViewHas('totalResultados', 0)
            ->call('limpiarFiltros')->assertViewHas('totalResultados', 10);
        Http::assertNothingSent();
    }

    public function test_compartir_abre_la_programacion_con_el_paquete_elegido(): void
    {
        $parametros = ['agencia_id' => 2, 'programacion_id' => 'mochima-7'];
        $individual = route('agencias.programaciones.show', $parametros + ['opcion' => 14]);
        $pareja = route('agencias.programaciones.show', $parametros + ['opcion' => 24]);

        Livewire::test(DetalleViaje::class, $parametros)
            ->assertSee(rawurlencode($individual), false)
            ->call('seleccionarPaquete', '24')
            ->assertSee(rawurlencode($pareja), false)
            ->assertDontSee(rawurlencode($individual), false);

        $this->get($pareja)->assertOk()->assertSee('2 personas incluidas')
            ->assertSee('https://www.facebook.com/sharer/sharer.php?u='.rawurlencode($pareja), false)
            ->assertSee('value="'.$pareja.'"', false);
    }

    public function test_la_url_selecciona_un_paquete_de_la_salida(): void
    {
        $this->get(self::RUTA.'?paquete=24')->assertOk()->assertSee('2 personas incluidas');
        $this->get(self::RUTA.'?opcion=14&paquete=24')->assertOk()->assertSee('1 persona incluida');
        $this->get(self::RUTA.'?opcion=999')->assertNotFound();
        $this->get(self::RUTA.'?opcion[]=14')->assertNotFound();
    }

    public function test_seleccion_y_viajeros_se_comparten_por_id_de_programacion(): void
    {
        $parametros = ['agencia' => 2, 'programacion_id' => 7];
        $detalle = Livewire::test(DetalleViaje::class, $parametros)->call('agregar')
            ->call('seleccionarPaquete', '24')->call('agregar')->assertSee('USD 385.00');
        $detalle->call('continuar')->assertSet('mostrarLogin', true)->assertSet('mostrarViajeros', false);
        $cliente = new \App\Models\User();
        $cliente->id = 1;
        $this->actingAs($cliente, 'web');
        $detalle->call('continuar')->assertSet('mostrarLogin', false)->assertSet('mostrarViajeros', true);
        Livewire::test(Viajeros::class, $parametros)
            ->set('nombres.14', ['Ana'])->set('nombres.24', ['Luis', 'María'])->call('guardar')->assertHasNoErrors();
        $this->assertSame(['Luis', 'María'], session('turismo.viajeros.7.24'));
        Livewire::test(DetalleViaje::class, $parametros)->call('quitar', '24')->assertDontSee('USD 385.00');
    }

    public function test_rechaza_salidas_ajenas_inactivas_y_agencias_bloqueadas(): void
    {
        $this->get('/agencia/3/programaciones/7')->assertNotFound();
        $this->get('/agencia/2/programaciones/otro-7')->assertNotFound();
        DB::table('programacion_paquetes')->where('id', 14)->update(['estatus' => 0]);
        $this->get(self::RUTA.'?opcion=14')->assertNotFound();
        DB::table('agencias')->update(['bloqueada_por_cobranza_at' => now()]);
        $this->get(self::RUTA)->assertNotFound();
        $this->get('/resultados')->assertOk()->assertDontSee('pareja.jpg');
        Http::assertNothingSent();
    }

    public function test_los_paquetes_de_taquilla_se_excluyen_de_todas_las_entradas_web(): void
    {
        DB::table('programacion_paquetes')->where('id', 24)->update(['habilitar_ventas' => false]);
        DB::table('banners_destacados')->insert([
            'agencia_id' => 2, 'principal' => 1, 'estatus' => 1, 'titulo' => 'Promoción de taquilla', 'programacion_paquete_id' => 24,
        ]);
        foreach (['/', '/resultados', '/agencias/2'] as $ruta) {
            $this->get($ruta)->assertOk()->assertSee('USD 135.00')->assertDontSee('USD 250.00')->assertDontSee('Promoción de taquilla');
        }
        $this->get(self::RUTA.'?opcion=24')->assertNotFound();
        $this->get(self::RUTA.'?opcion=14')->assertOk()->assertDontSee('USD 250.00');
        DB::table('programacion_paquetes')->update(['habilitar_ventas' => false]);
        $this->get(self::RUTA)->assertNotFound();
        $this->get('/resultados')->assertOk()->assertSee('No encontramos salidas con esos filtros');
    }

    public function test_disponibilidad_se_lee_sin_modificar_reservas(): void
    {
        foreach ([[1, now()->addMinute(), 2], [1, now()->subMinute(), 4], [2, null, 1], [3, null, 2]] as [$estado, $fecha, $cupos]) {
            DB::table('reservas')->insert(['programacion_id' => 7, 'estado_pago' => $estado, 'fecha_expiracion' => $fecha, 'cupos_retenidos' => $cupos]);
        }
        $salida = app(CotizacionService::class)->obtenerDetalleViaje(2, '7')['datos'];
        $this->assertSame(5, $salida['cupos_disponibles']);
        $this->assertSame(['Guía local'], $salida['paquetes'][0]['servicios_incluidos']);
        $this->assertSame('Condiciones de la agencia', $salida['paquetes'][0]['politicas']);
        $this->assertSame(4, DB::table('reservas')->count());
    }
}
