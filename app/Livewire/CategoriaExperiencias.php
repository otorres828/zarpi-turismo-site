<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.home')]
class CategoriaExperiencias extends Component
{
    #[Locked]
    public string $categoria;

    #[Locked]
    public array $categoriaActual = [];

    #[Locked]
    public array $programaciones = [];

    public function mount(string $categoria): void
    {
        $this->categoria = $categoria;
        $categorias = config('home-turismo.categorias', []);
        $this->categoriaActual = collect($categorias)->firstWhere('id', $categoria) ?? [];

        if (! $this->categoriaActual) {
            abort(404);
        }

        $this->programaciones = array_values(array_map(function (array $programacion) {
            $programacion['imagen_url'] = asset($programacion['imagen']);

            return $programacion;
        }, array_filter(
            config('home-turismo.programaciones', []),
            fn (array $programacion) => $programacion['categoria'] === $categoria,
        )));
    }

    public function render()
    {
        return view('livewire.categoria-experiencias');
    }
}
