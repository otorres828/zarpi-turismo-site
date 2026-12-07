<?php

namespace Tests\Feature;

use App\Livewire\Programaciones\Detalle;
use App\Livewire\Programaciones\Viajeros;
use App\Livewire\Viajes\Resultados;
use Livewire\Livewire;
use Tests\TestCase;

class SeleccionSalidaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_una_tarjeta_abre_el_paquete_que_cumple_ambos_filtros(): void
    {
        $salida = config('home-turismo.programaciones.0');
        $salida['paquetes']['pareja']['categoria'] = 'cultural';
        config(['home-turismo.programaciones' => [$salida]]);

        $home = $this->get('/')->assertOk()->assertSee('/paquetes/individual')->assertSee('/paquetes/pareja');
        $this->assertSame(2, substr_count($home->getContent(), 'class="offer-card"'));
        Livewire::test(Resultados::class)
            ->assertSee('1</strong> de 1 resultados', false)
            ->set('categoriasSeleccionadas', ['cultural'])
            ->assertSee('opcion=pareja')->assertSee('USD 250.00')
            ->set('precioHasta', '200')->assertSee('0</strong> resultados', false);
        Livewire::withQueryParams(['paquete' => 'pareja'])
            ->test(Detalle::class, ['slug' => 'mochima-mar-adentro'])
            ->assertSet('paqueteId', 'pareja')->assertDontSee('role="tablist"', false);
        $this->get('/programaciones/mochima-mar-adentro?paquete=inexistente')->assertNotFound();
    }

    public function test_combina_dos_paquetes_y_conserva_tres_viajeros_de_la_misma_salida(): void
    {
        $slug = 'mochima-mar-adentro';
        Livewire::test(Detalle::class, ['slug' => $slug])
            ->call('agregar');
        Livewire::withQueryParams(['paquete' => 'pareja'])->test(Detalle::class, ['slug' => $slug])
            ->call('agregar')
            ->assertSee('USD 385.00')->assertSee('Continuar con los viajeros');

        Livewire::test(Viajeros::class, ['slug' => $slug])
            ->assertSet('nombres.pareja', ['', ''])
            ->set('nombres.individual', ['Ana'])->set('nombres.pareja', ['José', 'Luz'])
            ->call('guardar')->assertHasNoErrors();
        Livewire::test(Viajeros::class, ['slug' => $slug])->assertSet('nombres.pareja.1', 'Luz');

        Livewire::withQueryParams(['paquete' => 'doble'])->test(Detalle::class, ['slug' => 'un-respiro-en-los-andes'])
            ->assertDontSee('Continuar con los viajeros')->call('agregar')->assertSee('USD 240.00');
        Livewire::withQueryParams(['paquete' => 'individual'])->test(Detalle::class, ['slug' => $slug])
            ->assertSee('USD 385.00')->call('quitar', 'pareja')->assertDontSee('USD 385.00');
        $this->assertNull(session('turismo.viajeros.'.$slug.'.pareja'));
    }

    public function test_dos_vistas_comparten_seleccion_y_solo_la_general_tiene_galeria_y_pestanas(): void
    {
        $slug = 'canaima-una-historia-viva';
        $this->get('/programaciones/'.$slug)->assertOk()->assertSee('Foto siguiente')
            ->assertSee('role="tablist"', false);
        Livewire::test(Detalle::class, ['slug' => $slug])->call('seleccionarPaquete', 'doble')
            ->assertSet('paqueteId', 'doble')->call('agregar');
        $this->get('/programaciones/'.$slug.'/paquetes/doble')->assertOk()
            ->assertDontSee('role="tablist"', false)->assertSee('Continuar con los viajeros');
    }

    public function test_viajeros_sin_seleccion_regresa_al_detalle(): void
    {
        $slug = 'mochima-mar-adentro';
        $this->get(route('programaciones.viajeros', $slug))
            ->assertRedirect(route('programaciones.show', $slug));
    }
}
