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
    public array $sugerencias = [];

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
        $this->sugerencias = $this->crearSugerencias();
    }

    public function render()
    {
        return view('livewire.home');
    }

    protected function crearSugerencias(): array
    {
        $destinos = array_map(fn (array $destino) => [
            'nombre' => $destino['nombre'],
            'detalle' => $destino['estado'] ?? 'Destino',
            'tipo' => 'Destino',
            'url' => route('home').'#destino-'.str($destino['nombre'])->slug(),
        ], $this->destinos);

        $programaciones = array_map(fn (array $programacion) => [
            'nombre' => $programacion['nombre'],
            'detalle' => $programacion['destino'].' · '.$programacion['fecha'],
            'tipo' => 'Próxima salida',
            'url' => route('home').'#programacion-'.str($programacion['nombre'])->slug(),
        ], $this->programaciones);

        $agencias = array_map(fn (array $agencia) => [
            'nombre' => $agencia['nombre'],
            'detalle' => 'Conoce sus experiencias y próximas salidas',
            'tipo' => 'Agencia',
            'url' => route('agencias.home', ['agencia_id' => $agencia['id']]),
        ], $this->agencias);

        return array_merge($destinos, $programaciones, $agencias);
    }
}
