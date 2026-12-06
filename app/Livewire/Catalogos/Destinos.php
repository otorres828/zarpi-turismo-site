<?php

namespace App\Livewire\Catalogos;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.home')]
class Destinos extends Component
{
    public array $destinos = [];

    public function mount(): void
    {
        $this->destinos = array_map(fn (array $destino) => [
            ...$destino,
            'imagen_url' => asset($destino['imagen']),
        ], config('home-turismo.destinos', []));
    }

    public function render()
    {
        return view('livewire.catalogos.destinos', [
            'totalDestinos' => count($this->destinos),
        ]);
    }
}
