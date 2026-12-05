<?php

namespace App\Livewire\Checkout;

use App\Support\PersonalData;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.checkout')]
class PendienteReserva extends Component
{
    #[Locked]
    public array $pago = [];

    #[Locked]
    public string $whatsappEmpresa = '';

    // Consume una sola vez la confirmación del reporte del usuario autenticado.
    public function mount(int $reserva_id): void
    {
        $pago = session()->pull('checkout-pago-pendiente.'.Auth::guard('web')->id().'.'.$reserva_id, []);
        if (! is_array($pago) || (int) ($pago['reserva_id'] ?? 0) !== $reserva_id || (int) ($pago['estado_pago'] ?? 0) !== 3
            || ! is_string($pago['codigo_referencia'] ?? null) || trim($pago['codigo_referencia']) === '') {
            // Destino provisional hasta implementar el detalle de la reserva en el perfil.
            $this->redirectRoute('lookup');

            return;
        }

        $this->pago = $pago;
        $this->prepararContacto();
    }

    public function render()
    {
        return view('livewire.checkout.pendiente-reserva');
    }

    private function prepararContacto(): void
    {
        $telefono = $this->pago['telefono_empresa'] ?? null;
        $numero = is_string($telefono) ? PersonalData::normalizarTelefono($telefono) : null;
        if (! $numero || ! preg_match('/^[1-9][0-9]{7,14}$/', $numero)
            || (! str_starts_with(trim($telefono), '+') && ! preg_match('/^58[0-9]{10}$/', $numero))
            || ! preg_match('/^\+?[0-9\s().-]+$/', trim($telefono))) {
            return;
        }

        $this->whatsappEmpresa = 'https://wa.me/'.$numero.'?text='.rawurlencode('Hola, reporté el pago de mi reserva '.$this->pago['codigo_referencia'].' y quisiera consultar su estado.');
    }
}
