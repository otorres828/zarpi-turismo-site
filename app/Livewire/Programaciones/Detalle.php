<?php

namespace App\Livewire\Programaciones;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.home')]
class Detalle extends Component
{
    public array $programacion = [];

    public array $agencia = [];

    public function mount(string $slug): void
    {
        $programacion = collect(config('home-turismo.programaciones', []))
            ->first(fn (array $item) => str($item['nombre'])->slug()->toString() === $slug);

        abort_if($programacion === null, 404);

        $this->programacion = [
            ...$programacion,
            'imagen_url' => asset($programacion['imagen']),
        ];

        $this->agencia = collect(config('home-turismo.agencias', []))
            ->first(fn (array $item) => (int) $item['id'] === (int) $programacion['agencia_id']) ?? [];

        if ($this->agencia) {
            $this->agencia['logo_url'] = asset($this->agencia['logo_url']);
        }
    }

    public function render()
    {
        return view('livewire.programaciones.detalle');
    }
}
