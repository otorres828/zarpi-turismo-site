<?php

namespace App\Livewire;

use App\Http\Resources\DetalleViajeResource;
use App\Models\PaqueteCategoria;
use App\Services\CotizacionService;
use App\Services\HomeService;
use Illuminate\Database\QueryException;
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

    public function mount(CotizacionService $servicio, HomeService $home): void
    {
        $this->categorias = PaqueteCategoria::searchHome();

        $programaciones = $servicio->obtenerProgramaciones();

        $this->catalogoDisponible = count($programaciones) > 0;

        $salidas = DetalleViajeResource::collection($programaciones)->resolve();     

        $this->programaciones = ProgramacionCatalogo::ofertas($salidas);

        try {
            $this->destinos = $home->destinos(12);
            $this->agencias = $home->agencias(20);
        } catch (QueryException $e) {
            report($e);
        }

        $this->sugerencias = [
            ...array_map(fn (array $destino) => [
                'tipo' => 'Destino',
                'nombre' => $destino['nombre'],
                'detalle' => $destino['estado'].' · '.$destino['agencia'],
                'url' => route('resultados', ['destino' => [$destino['id']]]),
            ], $this->destinos),
            ...array_map(fn (array $programacion) => [
                'tipo' => 'Próxima salida',
                'nombre' => $programacion['nombre'].' · '.$programacion['nombre_paquete'],
                'detalle' => $programacion['destino'].' · '.$programacion['fecha'],
                'url' => route('agencias.programaciones.show', ['agencia_id' => $programacion['agencia_id'], 'programacion_id' => $programacion['slug'] ?? $programacion['id'], 'opcion' => $programacion['paquete_id']]),
            ], $this->programaciones),
            ...array_map(fn (array $agencia) => [
                'tipo' => 'Agencia',
                'nombre' => $agencia['nombre'],
                'detalle' => 'Agencia de turismo',
                'url' => route('agencias.show', $agencia['id']),
            ], $this->agencias),
        ];
    }

    public function render()
    {
        return view('livewire.home');
    }
}
