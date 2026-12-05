<?php

namespace Tests\Feature;

use App\Livewire\Checkout;
use App\Livewire\Help;
use App\Livewire\Login;
use App\Livewire\Viajes\ConsultarViaje;
use App\Livewire\Passengers;
use App\Livewire\Register;
use App\Livewire\Results;
use App\Livewire\Components\SearchForm;
use App\Models\Booking;
use App\Models\User;
use App\Support\DemoTrips;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class MigrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function selection(): array
    {
        return ['origen' => 'Caracas', 'destino' => 'Valencia', 'fecha' => today()->toDateString(), 'trip' => DemoTrips::all('Caracas', 'Valencia')[0]];
    }

    private function passenger(): array
    {
        return ['name' => 'Ana Pérez', 'type' => 'adulto', 'docPrefix' => 'V-', 'docNumber' => '12345678', 'email' => 'ana@example.test', 'phone' => '04121234567', 'birthdate' => ''];
    }

    public function test_all_original_pages_render(): void
    {
        $booking = Booking::create(['code' => 'DEMO-TESTCODE1234', 'travel_date' => today()->toDateString(), 'selection' => $this->selection(), 'passengers' => [$this->passenger()], 'reference' => '123456', 'status' => 'confirmed']);
        $this->withSession(['selection' => $this->selection(), 'passengers' => [$this->passenger()], 'booking' => $booking->code]);
        foreach (['/', '/resultados?origen=Caracas&destino=Valencia', '/viaje?origen=Caracas&destino=Valencia', '/consultar-viaje', '/checkout/exito', '/checkout/pasajeros', '/checkout/pagar', '/checkout/por-confirmar', '/iniciar-sesion', '/registrarse', '/promociones', '/ayuda', '/ayuda/categorias', '/ayuda/categoria', '/ayuda/articulo/pago-movil', '/ayuda2'] as $url) {
            $response = $this->withSession(['selection' => $this->selection(), 'passengers' => [$this->passenger()], 'booking' => $booking->code])->get($url);
            $this->assertSame(200, $response->status(), $url.' '.$response->getContent());
            $response->assertOk()->assertSee('wire:snapshot', false);
        }
    }

    public function test_unknown_article_is_404(): void
    {
        $this->get('/ayuda/articulo/desconocido')->assertNotFound();
    }

    public function test_search_validates_route_and_date(): void
    {
        config(['services.cms.url' => null]);

        Livewire::test(SearchForm::class)
            ->set('origen', 'Caracas')
            ->set('destino', 'Caracas')
            ->set('fecha', today()->subDay()->toDateString())
            ->call('search')
            ->assertHasErrors(['origenTerminalId', 'destinoTerminalId', 'fecha']);

        Livewire::test(SearchForm::class)
            ->set('origen', 'Caracas')
            ->set('destino', 'Valencia')
            ->set('fecha', today()->toDateString())
            ->call('search')
            ->assertHasErrors(['origenTerminalId', 'destinoTerminalId'])
            ->assertHasNoErrors('fecha');
    }

    public function test_results_load_all_trips_for_client_side_filtering(): void
    {
        Livewire::withQueryParams(['origen' => 'Caracas', 'destino' => 'Valencia', 'transporte' => 'autobus'])
            ->test(Results::class)
            ->assertViewHas('resultsData', fn ($data) => count($data['trips']) === 9);
    }

    public function test_passengers_validate_and_persist(): void
    {
        $this->withSession(['selection' => $this->selection()]);
        $component = Livewire::test(Passengers::class)->call('proceed')->assertHasErrors('selection');
        $component->call('addPassenger')->set('draft', $this->passenger())->call('savePassenger')->assertHasNoErrors();
        $component->set('email', 'ana@example.test')->set('phone', '04121234567')->call('proceed')->assertHasNoErrors()->assertRedirect('/checkout/pagar');
        $this->assertSame('Ana Pérez', session('passengers.0.name'));
        $component->call('removePassenger', 0);
        $this->assertCount(0, $component->get('passengers'));
        $this->assertNull(session('passengers'));
    }

    public function test_demo_payment_stays_pending_and_is_idempotent(): void
    {
        $this->withSession(['selection' => $this->selection(), 'passengers' => [$this->passenger()]]);
        $component = Livewire::test(Checkout::class)->set('reference', 'abc')->call('confirm')->assertHasErrors('reference');
        $component->set('reference', '123456')->call('confirm')->assertHasNoErrors()->assertRedirect('/checkout/por-confirmar');
        $component->call('confirm');
        $this->assertDatabaseCount('bookings', 1);
        $this->assertDatabaseHas('bookings', ['status' => 'pending']);
        $this->get('/checkout/exito')->assertRedirect('/checkout/por-confirmar');
    }

    public function test_lookup_does_not_fabricate_ticket(): void
    {
        \Illuminate\Support\Facades\Http::fake(['*' => \Illuminate\Support\Facades\Http::response([], 404)]);
        Livewire::test(ConsultarViaje::class)->set('codigoReferencia', 'NONEXISTENT')->call('consultar')->assertSet('reserva', [])->assertSee('No encontramos una reserva con ese localizador');
    }

    public function test_register_and_login_use_real_authentication(): void
    {
        Livewire::test(Register::class)->set('name', 'Ana Pérez')->set('email', 'ana@example.test')->set('document', 'V-12345678')->set('password', 'SafePass123')->set('terms', true)->call('register')->assertHasNoErrors()->assertRedirect('/');
        $this->assertAuthenticated();
        $user = User::first();
        $this->assertTrue(Hash::check('SafePass123', $user->password));
        auth()->logout();
        Livewire::test(Login::class)->set('email', 'ana@example.test')->set('password', 'wrong')->call('login')->assertHasErrors('email');
        Livewire::test(Login::class)->set('email', 'ana@example.test')->set('password', 'SafePass123')->call('login')->assertHasNoErrors()->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_help_accordion_toggles(): void
    {
        Livewire::test(Help::class)->call('toggleFaq', 0)->assertSet('openFaq', 0)->call('toggleFaq', 0)->assertSet('openFaq', null);
    }
}
