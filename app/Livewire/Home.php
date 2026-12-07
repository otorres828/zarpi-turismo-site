<?php

namespace App\Livewire;

use App\Services\CotizacionService;
use App\Support\ProgramacionCatalogo;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.home')]
class Home extends Component
{
    public array $categorias = [];

    public array $programaciones = [];

    public array $destinos = [];

    public array $agencias = [];

    public bool $catalogoDisponible = false;

    public array $sugerencias = [];

    public function mount(CotizacionService $servicio): void
    {
        $this->categorias = config('home-turismo.categorias', []);
        $respuesta = $servicio->obtenerProgramaciones();
        $salidas = array_map($servicio->prepararDetalle(...), $respuesta['datos']);
        $this->programaciones = ProgramacionCatalogo::ofertas($salidas);
        $this->catalogoDisponible = $respuesta['estado'] === 200;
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
                'nombre' => $programacion['nombre'].' · '.$programacion['nombre_paquete'],
                'detalle' => $programacion['destino'].' · '.$programacion['fecha'],
                'url' => route('programaciones.show', ['agencia' => $programacion['agencia_id'], 'programacion_id' => $programacion['slug'] ?? $programacion['id'], 'opcion' => $programacion['paquete_id']]),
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
