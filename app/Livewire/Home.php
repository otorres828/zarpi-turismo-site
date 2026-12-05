<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.home')]
class Home extends Component
{
    public array $categorias = [];

    public array $programaciones = [];

    public array $destinos = [];

    public array $agencias = [];

    public array $sugerencias = [];

    public function mount(): void
    {
        $this->categorias = config('home-turismo.categorias', []);
        $this->programaciones = array_map(fn (array $programacion) => [
            ...$programacion,
            'imagen_url' => asset($programacion['imagen']),
        ], config('home-turismo.programaciones', []));
        $this->destinos = array_map(fn (array $destino) => [
            ...$destino,
            'imagen_url' => asset($destino['imagen']),
        ], config('home-turismo.destinos', []));
        $this->agencias = array_map(fn (array $agencia) => [
            ...$agencia,
            'logo_url' => asset($agencia['logo_url']),
        ], config('home-turismo.agencias', []));

        $this->sugerencias = [
            ...array_map(fn (array $destino) => [
                'tipo' => 'Destino',
                'nombre' => $destino['nombre'],
                'detalle' => $destino['estado'].' · '.$destino['agencia'],
                'url' => route('home').'#destino-'.str($destino['nombre'])->slug(),
            ], $this->destinos),
            ...array_map(fn (array $programacion) => [
                'tipo' => 'Próxima salida',
                'nombre' => $programacion['nombre'],
                'detalle' => $programacion['destino'].' · '.$programacion['fecha'],
                'url' => route('home').'#programacion-'.str($programacion['nombre'])->slug(),
            ], $this->programaciones),
            ...array_map(fn (array $agencia) => [
                'tipo' => 'Agencia',
                'nombre' => $agencia['nombre'],
                'detalle' => 'Agencia de turismo',
                'url' => '/agencias/'.$agencia['id'],
            ], $this->agencias),
        ];
    }

    public function render()
    {
        return view('livewire.home');
    }
}
