<?php

namespace App\Livewire\Perfil;

use App\Livewire\Concerns\ConTienda;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.home')]
class Inicio extends Component
{
    use ConTienda;

    public function render(): View
    {
        return view('livewire.perfil.inicio');
    }
}
