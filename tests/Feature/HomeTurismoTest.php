<?php

namespace Tests\Feature;

use App\Livewire\Agencias\HomeAgencia;
use App\Services\HomeService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\Fixtures\CatalogoTuristico;
use Tests\TestCase;

class HomeTurismoTest extends TestCase
{
    use CatalogoTuristico;

    protected function setUp(): void
    {
        parent::setUp();
        $this->prepararCatalogo();
    }

    public function test_home_y_directorios_usan_los_registros_del_crm(): void
    {
        foreach (['/', '/home'] as $url) {
            $pagina = $this->get($url)->assertOk()->assertSee('Mochima')->assertSee('BeachCamp')
                ->assertSee('USD 135.00')->assertSee('USD 250.00')->assertSee('logos/2/logo.webp')
                ->assertSee('¿Qué tienes en mente?')->assertSee('home-autocomplete-results', false);
            foreach (config('home-turismo.categorias') as $categoria) {
                $pagina->assertSee($categoria['nombre']);
            }
            $html = $pagina->getContent();
            $this->assertSame(1, substr_count($html, 'id="buscar-viaje"'));
            $this->assertLessThan(strpos($html, 'id="destinos"'), strpos($html, 'class="home-categories'));
            $this->assertLessThan(strpos($html, 'class="home-categories'), strpos($html, 'home-programacion-carousel'));
        }
        $this->get('/agencias')->assertOk()->assertSee(route('agencias.show', 2));
        $this->get('/destinos')->assertOk()->assertSee('destinos/2/card.jpg');
        Http::assertNothingSent();
    }

    public function test_el_home_limita_sus_tarjetas_y_resultados_conserva_el_total(): void
    {
        for ($i = 0; $i < 20; $i++) {
            DB::table('programacion_paquetes')->insert(['programacion_id' => 7, 'paquete_id' => 4, 'precio' => 100 + $i]);
        }

        $home = $this->get('/')->assertOk();
        $this->assertSame(12, substr_count($home->getContent(), 'class="offer-card"'));
        $resultados = $this->get('/resultados')->assertOk()->assertSee('de 22 resultados');
        $this->assertSame(6, substr_count($resultados->getContent(), 'class="offer-card"'));
    }

    public function test_home_sin_ofertas_y_agencias_bloqueadas(): void
    {
        DB::table('agencias')->update(['bloqueada_por_cobranza_at' => now()]);
        $this->get('/home')->assertOk()->assertSee('Pronto publicaremos nuevas salidas')
            ->assertSee('Pronto encontrarás aquí nuestras agencias asociadas.')->assertDontSee('BeachCamp');
        $this->get('/agencias/2')->assertNotFound();
        $this->get('/agencias/999')->assertNotFound();
        $this->get('/agencias/no-es-un-id')->assertNotFound();
    }

    public function test_home_de_agencia_respeta_cupos_y_destinos_valorados(): void
    {
        $this->get('/agencias/2')->assertOk()->assertSee('Escápate al mar')->assertSee('USD 250.00')
            ->assertSee('03-01-2027')->assertSee('5.0 / 5')->assertSee('banners/2/playa.webp');
        DB::table('reservas')->insert(['programacion_id' => 7, 'estado_pago' => 2, 'cupos_retenidos' => 9]);
        Livewire::test(HomeAgencia::class, ['agencia_id' => 2])->assertSee('USD 135.00')->assertDontSee('USD 250.00');
        Http::assertNothingSent();
    }

    public function test_promociones_solo_publican_enlaces_e_imagenes_validos(): void
    {
        DB::table('banners_destacados')->insert(['agencia_id' => 2, 'principal' => 1, 'estatus' => 1,
            'titulo' => 'Promoción', 'link' => 'javascript:alert(1)', 'imagen' => '../archivo']);
        $destacado = app(HomeService::class)->agencia(2)['banner_destacado'];
        $this->assertNull($destacado['link']);
        $this->assertNull($destacado['imagen_url']);
    }

    public function test_una_falla_de_lectura_oculta_las_salidas_y_permite_reintentar_en_agencia(): void
    {
        DB::statement('ALTER TABLE programacion_paquetes RENAME TO ofertas_temporales');
        $this->get('/')->assertOk()->assertDontSee('id="proximas-programaciones"', false)->assertSee('BeachCamp');
        $agencia = Livewire::test(HomeAgencia::class, ['agencia_id' => 2])->assertSee('No pudimos cargar');
        DB::statement('ALTER TABLE ofertas_temporales RENAME TO programacion_paquetes');
        $agencia->call('reintentar')->assertSet('errorCarga', '')->assertSee('USD 135.00');
    }
}
