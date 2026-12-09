<?php

namespace App\Livewire\Catalogos;

use App\Livewire\Concerns\ConTienda;
use App\Services\HomeService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.home')]
class Destinos extends Component
{
    use ConTienda;

    public array $destinos = [];

    public function mount(HomeService $catalogo): void
    {
        $this->destinos = $catalogo->destinos();
    }

    public function render()
    {
        return view('livewire.catalogos.destinos', [
            'totalDestinos' => count($this->destinos),
        ]);
    }
}
