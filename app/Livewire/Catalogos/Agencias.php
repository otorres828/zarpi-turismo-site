<?php

namespace App\Livewire\Catalogos;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.home')]
class Agencias extends Component
{
    public array $agencias = [];

    public function mount(): void
    {
        $this->agencias = array_map(fn (array $agencia) => [
            ...$agencia,
            'logo_url' => asset($agencia['logo_url']),
        ], config('home-turismo.agencias', []));
    }

    public function render()
    {
        return view('livewire.catalogos.agencias', [
            'totalAgencias' => count($this->agencias),
        ]);
    }
}
