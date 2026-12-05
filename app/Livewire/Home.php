<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.home')]
class Home extends Component
{
    #[Locked]
    public array $destinos = [];

    #[Locked]
    public array $agencias = [];

    #[Locked]
    public array $categorias = [];

    #[Locked]
    public array $programaciones = [];

    public function mount(): void
    {
        $this->categorias = config('home-turismo.categorias', []);
        $this->programaciones = array_map(function (array $programacion) {
            $programacion['imagen_url'] = asset($programacion['imagen']);

            return $programacion;
        }, config('home-turismo.programaciones', []));
        $this->destinos = array_map(function (array $destino) {
            $destino['imagen_url'] = asset($destino['imagen']);

            return $destino;
        }, config('home-turismo.destinos', []));
        $this->agencias = array_map(function (array $agencia) {
            $agencia['logo_url'] = isset($agencia['logo_url']) ? asset($agencia['logo_url']) : null;

            return $agencia;
        }, config('home-turismo.agencias', []));
    }

    public function render()
    {
        return view('livewire.home');
    }
}
