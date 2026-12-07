<?php

namespace Tests\Feature;

use App\Livewire\Agencias\HomeAgencia;
use App\Services\HomeService;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class HomeTurismoTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['services.api.base_url' => 'https://crm.example.test/api/']);
        Http::preventStrayRequests();
        Http::fake(['https://crm.example.test/api/v1/programaciones' => fn () => Http::response([
            'data' => $this->catalogoDePrueba(),
        ])]);
    }

    public function test_home_general_y_alias_consultan_el_catalogo_publico(): void
    {
        foreach (['/', '/home'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('Mochima')->assertSee('Mérida')->assertSee('Canaima')
                ->assertSee('BeachCamp')->assertSee('Andes Travel')->assertSee('Orinoco Aventura')
                ->assertSee(route('agencias.index'), false)
                ->assertSee('assets/img/home/mochima.jpg', false)
                ->assertDontSee('Autobús')->assertDontSee('Buscar pasajes')
                ->assertSee('¿Qué tienes en mente?')
                ->assertDontSee('home-categoria')
                ->assertSee('home-autocomplete-results', false)
                ->assertSee('Buscar');
            $content = $this->get($url)->getContent();
            $this->assertSame(1, substr_count($content, 'id="buscar-viaje"'));
            $this->assertLessThan(strpos($content, 'home-discover-art'), strpos($content, 'id="buscar-viaje"'));
            $this->assertLessThan(strpos($content, 'id="destinos"'), strpos($content, 'class="home-categories'));
            $this->assertLessThan(strpos($content, 'class="home-categories'), strpos($content, 'home-programacion-carousel'));
        }
        Http::assertSent(fn ($request) => $request->url() === 'https://crm.example.test/api/v1/programaciones');
    }

    public function test_home_omite_la_seccion_de_salidas_si_falla_el_catalogo(): void
    {
        config(['services.api.base_url' => 'https://crm-caido.example.test/api']);
        Http::fake(['https://crm-caido.example.test/api/v1/programaciones' => Http::sequence()
            ->push([], 503)->push([], 429)]);

        foreach (['/', '/home'] as $url) {
            $this->get($url)->assertOk()
                ->assertDontSee('No pudimos consultar las programaciones')
                ->assertDontSee('Hay demasiadas consultas')
                ->assertDontSee('id="proximas-programaciones"', false)
                ->assertSee('¿Qué tienes en mente?')
                ->assertSee('¿Qué te mueve?')
                ->assertSee('BeachCamp');
        }
    }

    public function test_catalogo_vacio_no_inventa_tarjetas(): void
    {
        config(['home-turismo.programaciones' => [], 'home-turismo.agencias' => []]);
        $this->get('/home')->assertOk()
            ->assertSee('Pronto publicaremos nuevas salidas para descubrir.')
            ->assertSee('Pronto encontrarás aquí nuestras agencias asociadas.')
            ->assertDontSee('Un respiro en los Andes');
        Http::assertSent(fn ($request) => $request->url() === 'https://crm.example.test/api/v1/programaciones');
    }

    public function test_conserva_la_api_actual_de_agencia_sin_exigir_campos_nuevos(): void
    {
        Http::fake(['https://crm.example.test/api/v1/agencias/1/home' => Http::response($this->agencia())]);
        Livewire::test(HomeAgencia::class, ['agencia_id' => 1])
            ->assertSee('Escápate al mar')->assertSee('Mochima en pareja')
            ->assertSee('USD 171.00')->assertSee('07-12-2026')
            ->assertSee('5.0 / 5')
            ->assertSee('https://crm.example.test/assets/img/banners/default.png', false)
            ->assertDontSee('Andes Travel');
        Http::assertSentCount(1);
        Http::assertSent(function ($request) {
            return ! $request->hasHeader('Authorization');
        });
    }

    public function test_agencia_inexistente_y_id_no_numerico(): void
    {
        Http::fake(['https://crm.example.test/api/v1/agencias/999/home' => Http::response([], 404)]);
        Livewire::test(HomeAgencia::class, ['agencia_id' => 999])->assertStatus(404);
        $this->get('/agencias/no-es-un-id')->assertNotFound();
        Http::assertSentCount(1);
    }

    public function test_reintento_y_secciones_vacias_de_la_agencia(): void
    {
        $empty = $this->agencia();
        $empty['proximos_viajes'] = [];
        $empty['destinos_destacados'] = [];
        Http::fake(['https://crm.example.test/api/v1/agencias/1/home' => Http::sequence()->push([], 503)->push($empty)]);
        Livewire::test(HomeAgencia::class, ['agencia_id' => 1])
            ->assertSee('No pudimos cargar la información de esta agencia.')
            ->call('reintentar')
            ->assertSet('errorCarga', '')
            ->assertSee('no tiene próximas salidas disponibles')
            ->assertSee('todavía no tiene destinos valorados');
        Http::assertSentCount(2);
    }

    public function test_normaliza_imagenes_y_descarta_enlaces_activos(): void
    {
        $data = $this->agencia();
        $data['banner_destacado'] = ['titulo' => 'Promoción', 'imagen_url' => 'javascript:alert(1)', 'link' => 'javascript:alert(1)'];
        Http::fake(['https://crm.example.test/api/v1/agencias/1/home' => Http::response($data)]);
        $result = app(HomeService::class)->agencia(1);
        $this->assertSame('https://crm.example.test/assets/img/banners/default.png', $result['banner_home']['imagen_url']);
        $this->assertNull($result['banner_destacado']['link']);
        $this->assertNull($result['banner_destacado']['imagen_url']);
    }

    public function test_las_fotografias_de_la_maqueta_existen_y_el_texto_se_escapa(): void
    {
        foreach (config('home-turismo.destinos') as $destination) {
            $this->assertFileExists(public_path($destination['imagen']));
        }
        config(['home-turismo.programaciones.0.nombre' => '<script>alert(1)</script>']);
        $this->get('/')->assertOk()->assertDontSee('<script>alert(1)</script>', false);
        Http::assertSent(fn ($request) => $request->url() === 'https://crm.example.test/api/v1/programaciones');
    }

    public function test_carrusel_muestra_20_logos_y_controles_accesibles(): void
    {
        $this->assertCount(20, config('home-turismo.agencias'));
        foreach (config('home-turismo.agencias') as $agency) {
            $this->assertFileExists(public_path($agency['logo_url']));
        }
        $response = $this->get('/home')->assertOk()
            ->assertSee('Ver agencias anteriores')
            ->assertSee('Ver agencias siguientes')
            ->assertSee('Venezuela Mágica');
        $this->assertSame(20, substr_count($response->getContent(), 'class="home-agency-slide"'));
        Http::assertSent(fn ($request) => $request->url() === 'https://crm.example.test/api/v1/programaciones');
    }

    public function test_home_presenta_categorias_y_programaciones_con_fecha_y_precio(): void
    {
        $this->assertCount(7, config('home-turismo.categorias'));
        $this->assertCount(8, config('home-turismo.programaciones'));
        $response = $this->get('/home')->assertOk()
            ->assertSee('Sal de la rutina.')
            ->assertSee('Mochima, mar adentro')
            ->assertSee('2027')
            ->assertSee('USD 135.00')
            ->assertSee('home-destinos-carrusel', false)
            ->assertSee('categoriasSeleccionadas', false)
            ->assertSee('Ver programaciones siguientes');
        foreach (config('home-turismo.categorias') as $category) {
            $response->assertSee($category['nombre']);
        }
        $this->assertSame(16, substr_count($response->getContent(), 'class="home-programacion-slide"'));
        Http::assertSent(fn ($request) => $request->url() === 'https://crm.example.test/api/v1/programaciones');
    }

    public function test_categoria_abre_sus_resultados_sin_filtrar_el_home_general(): void
    {
        Http::fake(['https://crm.example.test/api/v1/resultados*' => function ($request) {
            $this->assertSame(['playa'], $request['categoriasSeleccionadas']);
            $salidas = array_values(array_filter($this->catalogoDePrueba(), fn ($salida) => $salida['paquetes'][0]['categoria'] === 'playa'));

            return Http::response(['data' => [
                'salidas' => $salidas, 'destinos' => [], 'agencias' => [],
                'total' => array_sum(array_map(fn ($salida) => count($salida['paquetes']), $salidas)),
                'pagina' => 1, 'por_pagina' => 6,
            ]]);
        }]);
        $this->get(route('resultados', ['categoriasSeleccionadas' => ['playa']]))->assertOk()
            ->assertSee('Próximas experiencias')
            ->assertSee('Mochima, mar adentro')
            ->assertSee('Caribe para dos')
            ->assertDontSeeText('Un respiro en los Andes');

        $this->get('/')->assertOk()
            ->assertSee('Mochima, mar adentro')
            ->assertSee('Un respiro en los Andes');
        Http::assertSent(fn ($request) => $request->url() === 'https://crm.example.test/api/v1/programaciones');
    }

    private function catalogoDePrueba(): array
    {
        $salidas = [];
        foreach (config('home-turismo.programaciones') as $i => $salida) {
            $paquetes = [];
            foreach ($salida['paquetes'] as $oferta) {
                $paquetes[] = [
                    ...$oferta, 'id' => count($paquetes) + 1,
                    'categoria' => $salida['categoria'], 'categoria_nombre' => $salida['categoria_nombre'],
                ];
            }
            $salidas[] = [
                'id' => $i + 1, 'nombre' => $salida['nombre'],
                'agencia' => ['id' => $salida['agencia_id'], 'nombre' => $salida['agencia']],
                'destino' => ['id' => $salida['destino_id'], 'nombre' => $salida['destino'], 'banners' => []],
                'salida_at' => '2027-01-12T08:00:00-04:00', 'fin_at' => '2027-01-14T18:00:00-04:00',
                'paquetes' => $paquetes,
            ];
        }

        return $salidas;
    }

    private function agencia(): array
    {
        return [
            'banner_home' => ['titulo' => 'Escápate al mar', 'subtitulo' => 'Experiencias junto al mar.', 'imagen' => 'assets/img/banners/default.png'],
            'proximos_viajes' => [[
                'id' => 21,
                'programacion_id' => 4,
                'paquete' => 'Mochima en pareja',
                'programacion' => 'Navidad en Mochima',
                'descripcion' => 'Tres días para disfrutar del mar.',
                'salida_at' => '07-12-2026',
                'fin_at' => '09-12-2026',
                'personas_incluidas' => 2,
                'precio' => '171.00',
                'imagen_url' => null,
            ]],
            'banner_destacado' => [],
            'destinos_destacados' => [['id' => 11, 'nombre' => 'Mochima', 'puntuacion' => 5, 'imagen_url' => null]],
        ];
    }
}
