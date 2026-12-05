<?php

namespace App\Livewire\Perfil;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CuentaMenu extends Component
{
    public function render()
    {
        return view('livewire.perfil.cuenta-menu', ['usuario' => Auth::guard('web')->user()]);
    }

    // Finaliza la sesión y renueva el token CSRF antes de volver al inicio.
    public function logout()
    {
        Auth::guard('web')->logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('home');
    }
}
