<?php

namespace App\Livewire\Catalogos;

use App\Services\HomeService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.home')]
class Agencias extends Component
{
    public array $agencias = [];

    public function mount(HomeService $catalogo): void
    {
        $this->agencias = $catalogo->agencias();
    }

    public function render()
    {
        return view('livewire.catalogos.agencias', [
            'totalAgencias' => count($this->agencias),
        ]);
    }
}
