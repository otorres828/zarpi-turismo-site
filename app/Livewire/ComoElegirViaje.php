<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.home')]
class ComoElegirViaje extends Component
{
    public function render()
    {
        return view('livewire.como-elegir-viaje');
    }
}
