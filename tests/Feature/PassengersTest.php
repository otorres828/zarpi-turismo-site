<?php

namespace Tests\Feature;

use App\Livewire\Passengers;
use Livewire\Livewire;
use Tests\TestCase;

class PassengersTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->withSession(['selection' => ['origen' => 'Valencia', 'destino' => 'Caracas', 'fecha' => '2026-10-01', 'trip' => ['priceUsd' => 15]]]);
    }

    private function adult(string $document = '12345678'): array
    {
        return ['name' => 'Ana Pérez', 'type' => 'adulto', 'docPrefix' => 'V-', 'docNumber' => $document, 'birthdate' => ''];
    }

    public function test_canceling_a_new_or_edited_passenger_preserves_the_list(): void
    {
        $component = Livewire::test(Passengers::class)->call('addPassenger')->set('draft', $this->adult());
        $component->call('closePassengerModal')->assertSet('passengers', []);
        $component->call('addPassenger')->set('draft', $this->adult())->call('savePassenger');

        $component->call('editPassenger', 0)->set('draft.name', 'Cambio sin guardar')->call('closePassengerModal');

        $this->assertSame('Ana Pérez', $component->get('passengers')[0]['name']);
        Livewire::test(Passengers::class)->assertSee('Ana Pérez')->assertDontSee('Cambio sin guardar');
    }

    public function test_a_saved_edit_and_deletion_are_persisted(): void
    {
        $component = Livewire::test(Passengers::class)->call('addPassenger')->set('draft', $this->adult())->call('savePassenger');

        $component->call('editPassenger', 0)->set('draft.name', 'Ana Gómez')->call('savePassenger')->assertHasNoErrors()->assertSet('modalOpen', false);

        $this->assertSame('Ana Gómez', session('passengerList.0.name'));
        $component->call('removePassenger', 0)->assertSet('passengers', []);
        $this->assertSame([], session('passengerList'));
    }

    public function test_invalid_passenger_stays_in_modal_without_saving(): void
    {
        $component = Livewire::test(Passengers::class)->call('addPassenger');

        $component->call('savePassenger')->assertHasErrors(['draft.name', 'draft.docNumber'])->assertSee('Completa este campo.')->assertSet('modalOpen', true)->assertSet('passengers', []);
    }

    public function test_duplicate_document_is_rejected_without_adding_another_passenger(): void
    {
        $component = Livewire::test(Passengers::class)->call('addPassenger')->set('draft', $this->adult())->call('savePassenger');

        $component->call('addPassenger')->set('draft', $this->adult())->call('savePassenger')->assertHasErrors('draft.docNumber')->assertSee('Este documento ya está en tu lista de pasajeros.');

        $this->assertCount(1, $component->get('passengers'));
    }

    public function test_only_selected_passengers_reach_payment_with_contact_details(): void
    {
        $component = Livewire::test(Passengers::class)
            ->call('addPassenger')->set('draft', $this->adult())->call('savePassenger')
            ->call('addPassenger')->set('draft', $this->adult('87654321'))->call('savePassenger')
            ->set('email', 'ana@example.test')->set('phone', '04121234567');

        $component->call('togglePassenger', 0)->assertSee('$16.50')->call('proceed')->assertHasNoErrors()->assertRedirect('/checkout/pagar');

        $this->assertCount(1, session('passengers'));
        $this->assertSame('87654321', session('passengers.0.docNumber'));
        $this->assertSame('ana@example.test', session('passengers.0.email'));
        $this->assertSame('04121234567', session('passengers.0.phone'));
        $this->assertArrayNotHasKey('selected', session('passengers.0'));
        Livewire::test(Passengers::class)->assertSet('email', 'ana@example.test')->assertSet('passengers.0.selected', false);
    }

    public function test_selection_limit_can_be_released_and_reassigned(): void
    {
        session(['selection.trip.seatsLeft' => 1]);
        $component = Livewire::test(Passengers::class)
            ->call('addPassenger')->set('draft', $this->adult())->call('savePassenger')
            ->call('addPassenger')->set('draft', $this->adult('87654321'))->call('savePassenger');

        $component->assertSet('passengers.1.selected', false)->call('togglePassenger', 1)->assertHasErrors('selection');
        $component->call('togglePassenger', 0)->call('togglePassenger', 1)->assertHasNoErrors()->assertSet('passengers.0.selected', false)->assertSet('passengers.1.selected', true);
    }

    public function test_children_require_a_birthdate_and_an_accompanying_adult(): void
    {
        $this->travelTo(now()->setDate(2026, 9, 26));
        $component = Livewire::test(Passengers::class)->call('addPassenger')->set('draft.name', 'Luis Pérez')->set('draft.type', 'nino');
        $component->call('savePassenger')->assertHasErrors('draft.birthdate');
        $component->set('draft.birthdate', '2026-09-27')->call('savePassenger')->assertHasErrors('draft.birthdate');
        $component->set('draft.birthdate', '2020-01-01')->call('savePassenger')->assertHasNoErrors();

        $component->call('proceed')->assertHasErrors('selection')->assertSee('Selecciona un adulto que acompañe a los niños.');
        $component->call('addPassenger')->set('draft', $this->adult())->call('savePassenger')->set('email', 'ana@example.test')->set('phone', '04121234567')->call('proceed')->assertRedirect('/checkout/pagar');

        $this->assertSame('adulto', session('passengers.0.type'));
        $this->assertSame('nino', session('passengers.1.type'));
    }

    public function test_empty_selection_and_invalid_contact_cannot_continue(): void
    {
        $component = Livewire::test(Passengers::class);
        $component->call('proceed')->assertHasErrors('selection');
        $component->call('addPassenger')->set('draft', $this->adult())->call('savePassenger');

        $component->set('email', 'invalid')->set('phone', 'abc')->call('proceed')->assertHasErrors(['email', 'phone'])->assertNoRedirect();

        $this->assertNull(session('passengers'));
    }

    public function test_no_more_than_five_passengers_are_selected_even_with_more_seats(): void
    {
        session(['selection.trip.seatsLeft' => 20]);
        $component = Livewire::test(Passengers::class)->set('email', 'ana@example.test')->set('phone', '04121234567');
        foreach (range(1, 6) as $number) {
            $component->call('addPassenger')->set('draft', $this->adult((string) (12345670 + $number)))->call('savePassenger');
        }

        $component->assertSet('passengers.5.selected', false)->call('togglePassenger', 5)->assertHasErrors('selection')->assertSee('$82.50');

        Livewire::test(Passengers::class)->assertSet('email', 'ana@example.test')->assertSet('phone', '04121234567')->assertSet('passengers.5.selected', false);
    }

    public function test_sold_out_trip_cannot_select_passengers(): void
    {
        session(['selection.trip.soldOut' => true]);
        $component = Livewire::test(Passengers::class)->call('addPassenger')->set('draft', $this->adult())->call('savePassenger');

        $component->call('togglePassenger', 0)->assertHasErrors('selection')->assertSet('passengers.0.selected', false);
        $component->call('proceed')->assertNoRedirect();
    }
}
