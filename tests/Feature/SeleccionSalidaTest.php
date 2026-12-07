<?php

namespace Tests\Feature;

use App\Livewire\Programaciones\DetalleViaje;
use App\Livewire\Programaciones\Viajeros;
use App\Services\CotizacionService;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class SeleccionSalidaTest extends TestCase
{
    private const URL = 'https://crm.example.test/api/v1/programaciones';
    private const DETALLE = 'https://crm.example.test/api/v1/agencias/2/programaciones/7';
    private const RUTA = '/agencia/2/programaciones/7';
    private array $salida;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['services.api.base_url' => 'https://crm.example.test/api']);
        Http::preventStrayRequests();
        $this->salida = [
            'id' => 7, 'nombre' => 'Mochima',
            'agencia' => ['id' => 2, 'nombre' => 'BeachCamp'],
            'destino' => ['id' => 9, 'nombre' => 'Mochima', 'portada' => '/card.jpg', 'banners' => ['/banner.jpg']],
            'salida_at' => '2027-01-03T08:30:00-04:00', 'fin_at' => '2027-01-05T17:45:00-04:00',
            'paquetes' => [
                ['id' => 14, 'nombre' => 'Individual', 'precio' => '135.00', 'personas_incluidas' => 1],
                ['id' => 24, 'nombre' => 'Pareja', 'precio' => '250.00', 'personas_incluidas' => 2],
            ],
        ];
    }

    public function test_catalogo_y_detalle_usan_la_ruta_canonica_y_los_datos_publicos(): void
    {
        $this->salida['slug'] = 'mochima-7';
        $this->salida['paquetes'][0]['imagen_card_url'] = '/individual.jpg';
        $this->salida['paquetes'][1]['imagen_card_url'] = '/pareja.jpg';
        $rutaSlug = '/agencia/2/programaciones/mochima-7';
        $apiSlug = 'https://crm.example.test/api/v1/agencias/2/programaciones/mochima-7';
        Http::fake([
            self::URL => Http::response(['data' => [$this->salida]]),
            'https://crm.example.test/api/v1/resultados*' => function ($request) {
                $salida = $this->salida;
                if (isset($request['precioHasta'])) {
                    $this->assertEquals(150, $request['precioHasta']);
                    $salida['paquetes'] = [$salida['paquetes'][0]];
                }

                return Http::response(['data' => [
                    'salidas' => [$salida], 'destinos' => [], 'agencias' => [],
                    'total' => count($salida['paquetes']), 'pagina' => 1, 'por_pagina' => 6,
                ]]);
            },
            $apiSlug => Http::response(['data' => $this->salida]),
        ]);
        foreach (['/', '/resultados'] as $ruta) {
            $pagina = $this->get($ruta)->assertOk();
            $pagina->assertSee($rutaSlug.'?opcion=14', false)->assertSee($rutaSlug.'?opcion=24', false)
                ->assertSee('src="https://crm.example.test/individual.jpg"', false)
                ->assertSee('src="https://crm.example.test/pareja.jpg"', false);
            $this->assertSame(2, substr_count($pagina->getContent(), 'class="offer-card"'));
        }
        $this->get('/resultados?precioHasta=150')->assertOk()
            ->assertSee('src="https://crm.example.test/individual.jpg"', false)
            ->assertDontSee('src="https://crm.example.test/pareja.jpg"', false);
        $this->get($rutaSlug.'?opcion=24')->assertOk()->assertSee('role="tablist"', false)
            ->assertSee('https://crm.example.test/banner.jpg', false)
            ->assertSee('03/01/2027 08:30 AM')->assertSee('05/01/2027 05:45 PM')
            ->assertSee('USD 250.00')->assertSee('2 personas incluidas');
        $this->get($rutaSlug.'/paquetes/24')->assertNotFound();
        Http::assertSent(fn ($request) => $request->method() === 'GET' && $request->url() === $apiSlug);
    }

    public function test_cambiar_filtros_consulta_al_crm_y_vuelve_a_la_primera_pagina(): void
    {
        $consultas = [];
        Http::fake(['https://crm.example.test/api/v1/resultados*' => function ($request) use (&$consultas) {
            $consultas[] = $request->data();

            return Http::response(['data' => [
                'salidas' => [], 'destinos' => [], 'agencias' => [], 'por_pagina' => 6,
                'pagina' => (int) $request['pagina'], 'total' => isset($request['precioHasta']) ? 0 : 12,
            ]]);
        }]);

        Livewire::withQueryParams(['pagina' => 2])->test(\App\Livewire\Viajes\Resultados::class)
            ->set('precioHasta', '150')->assertSet('pagina', 1)
            ->set('categoriasSeleccionadas', ['playa'])
            ->call('limpiarFiltros');

        $this->assertEquals([
            ['pagina' => 2],
            ['precioHasta' => '150', 'pagina' => 1],
            ['categoriasSeleccionadas' => ['playa'], 'precioHasta' => '150', 'pagina' => 1],
            ['pagina' => 1],
        ], $consultas);
    }

    public function test_la_url_selecciona_un_paquete_de_la_salida(): void
    {
        Http::fake([self::DETALLE => Http::response(['data' => $this->salida])]);
        $this->get(self::RUTA.'?paquete=24')->assertOk()->assertSee('2 personas incluidas');
        $this->get(self::RUTA.'?opcion=14&paquete=24')->assertOk()->assertSee('1 persona incluida');
        $this->get(self::RUTA.'?opcion=999')->assertNotFound();
        $this->get(self::RUTA.'?opcion[]=14')->assertNotFound();
    }

    public function test_seleccion_y_viajeros_se_comparten_por_id_de_programacion(): void
    {
        Http::fake([self::DETALLE => Http::response(['data' => $this->salida])]);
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

    public function test_rechaza_agencia_incorrecta_y_ruta_no_numerica(): void
    {
        Http::fake(['https://crm.example.test/api/v1/agencias/3/programaciones/7' => Http::response(['data' => $this->salida])]);
        $this->get('/agencia/2/programaciones/mochima')->assertNotFound();
        Http::assertNothingSent();
        $this->get('/agencia/3/programaciones/7')->assertNotFound();
        Http::assertSentCount(1);
    }

    public function test_rechaza_detalle_invalido_y_maneja_ausencia_del_crm(): void
    {
        Http::fakeSequence()->push(['data' => ['id' => 99]])->push([], 404);
        $servicio = app(CotizacionService::class);
        $this->assertSame(503, $servicio->obtenerDetalleViaje(2, 7)['estado']);
        $this->get(self::RUTA)->assertNotFound();
    }
}
