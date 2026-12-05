<?php

namespace Tests\Feature;

use App\Livewire\Passengers;
use App\Livewire\Results;
use App\Livewire\Viajes\DetalleViaje;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class TransportResultsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function results(array $query = []): Testable
    {
        return Livewire::withQueryParams($query + ['origen' => 'Caracas', 'destino' => 'Valencia'])->test(Results::class);
    }

    public function test_results_deliver_the_complete_route_catalog_for_local_filtering(): void
    {
        $this->results(['transporte' => 'carro', 'minUsd' => '24', 'types' => '2'])
            ->assertViewHas('resultsData', fn ($data) => count($data['trips']) === 9
                && count(array_filter($data['trips'], fn ($trip) => $trip['transport'] === 'carro')) === 2
                && $data['origin'] === 'Caracas' && $data['destination'] === 'Valencia')
            ->assertSee('tripResults', false);
    }

    public function test_inventory_stays_scoped_to_the_requested_route(): void
    {
        $this->results(['destino' => 'Puerto La Cruz'])->assertViewHas('resultsData', fn ($data) => count($data['trips']) === 7
            && array_unique(array_column($data['trips'], 'transport')) === ['autobus']);
        $this->results(['destino' => 'Invalid'])->assertViewHas('resultsData', fn ($data) => $data['trips'] === []);
    }

    public function test_result_data_escapes_untrusted_route_text(): void
    {
        $this->results(['origen' => '<script>alert(1)</script>'])
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertViewHas('resultsData', fn ($data) => $data['trips'] === []);
    }

    public function test_car_details_preserve_mode_capacity_and_return_filter(): void
    {
        $component = Livewire::withQueryParams(['id' => 'carro-demo-1', 'origen' => 'Caracas', 'destino' => 'Valencia', 'transporte' => 'carro'])->test(DetalleViaje::class);

        $component->assertSee('Carro por puesto')->assertSee('Salida con hora fija')->assertSee('1 bolso de mano por persona')->assertDontSee('Andén 4')->assertDontSee('Asiento Semi-Cama');
        $this->assertSame('carro', session('selection.trip.transport'));
        $this->assertSame(3, session('selection.trip.seatsLeft'));
        Livewire::test(Passengers::class)->assertSee('0 de 3')->assertSee('Carro por puesto');
        $component->call('go', '/resultados')->assertRedirect('/resultados?'.http_build_query(['origen' => 'Caracas', 'destino' => 'Valencia', 'fecha' => today()->toDateString(), 'transporte' => 'carro']));
    }

    public function test_departure_on_filling_seats_is_labeled_and_wrong_route_is_rejected(): void
    {
        Livewire::withQueryParams(['id' => 'carro-demo-2', 'origen' => 'Caracas', 'destino' => 'Valencia'])->test(DetalleViaje::class)->assertSee('Sale al completar los puestos')->assertSee('Las horas de salida y llegada son estimadas');
        Livewire::test(Passengers::class)->assertSee('Salida al completar puestos.');
        $this->get('/viaje?id=carro-demo-1&origen=Caracas&destino=Puerto%20La%20Cruz')->assertNotFound();
    }
}
