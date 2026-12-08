<?php

namespace App\Livewire\Auth;

use App\Services\AutenticacionService;
use Illuminate\Support\Facades\Route;
use Livewire\Attributes\Locked;
use Livewire\Component;

class LoginModal extends Component
{
    public string $email = '';

    public string $password = '';

    #[Locked]
    public ?int $tarifaId = null;

    #[Locked]
    public bool $continuarReserva = false;

    // Conserva el viaje al que debe volver después de autenticarse.
    public function mount(?int $tarifaId = null, bool $continuarReserva = false): void
    {
        $this->tarifaId = $tarifaId;
        $this->continuarReserva = $continuarReserva;
    }

    public function render()
    {
        return view('livewire.auth.login-modal');
    }

    // Autentica desde el modal y recarga el detalle de la tarifa seleccionada.
    public function submit(): void
    {
        $this->email = mb_strtolower(trim($this->email));
        $this->resetValidation();
        $errores = app(AutenticacionService::class)->ingresar($this->email, $this->password);
        $this->reset('password');

        foreach ($errores as $campo => $mensaje) {
            $this->addError($campo, $mensaje);
        }

        if ($errores === []) {
            if ($this->continuarReserva) {
                $this->dispatch('cliente-autenticado-reserva');

                return;
            }

            if ($this->tarifaId !== null && Route::has('trip')) {
                $this->redirectRoute('trip', ['programacion_tramo_id' => $this->tarifaId]);

                return;
            }

            $this->redirectIntended(route('home'));
        }
    }
}
