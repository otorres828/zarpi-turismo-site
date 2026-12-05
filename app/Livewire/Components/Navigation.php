<?php

namespace App\Livewire\Components;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Navigation extends Component
{
    public string $pathname = '/';

    public string $origen = '';

    public string $destino = '';

    public string $formattedFecha = '';

    public bool $editing = false;

    public function mount(): void
    {
        $this->pathname = '/'.request()->path();
        if ($this->pathname === '//') {
            $this->pathname = '/';
        }
        $this->origen = is_string(request('origen')) ? request('origen') : session('selection.origen', 'Caracas');
        $this->destino = is_string(request('destino')) ? request('destino') : session('selection.destino', 'Valencia');
        $this->formattedFecha = is_string(request('fecha')) ? request('fecha') : session('selection.fecha', 'Fecha');
    }

    public function render()
    {
        return view('livewire.components.navigation', ['isAuthRoute' => in_array($this->pathname, ['/iniciar-sesion', '/registrarse'])]);
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('home');
    }

}
