<?php

namespace App\Livewire\Perfil;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.home')]
class MisViajeros extends Component
{
    public function render(): View
    {
        return view('livewire.perfil.mis-viajeros');
    }
}
