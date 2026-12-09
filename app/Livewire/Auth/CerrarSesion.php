<?php

namespace App\Livewire\Auth;

use App\Services\AutenticacionService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CerrarSesion extends Component
{
    public function salir(AutenticacionService $servicio): void
    {
        abort_unless(Auth::guard('web')->check(), 403);
        $servicio->salir();
        $this->redirectRoute('home', navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.cerrar-sesion');
    }
}
