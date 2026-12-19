<?php

namespace App\Livewire;

use App\Http\Resources\OfertaCardResource;
use App\Livewire\Concerns\ConTienda;
use App\Models\Destino;
use App\Models\OfertaPublica;
use App\Models\PaqueteCategoria;
use App\Services\HomeService;
use App\Support\TiendaAgencia;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.home')]
class Home extends Component
{
    use ConTienda;

    #[Locked]
    public array $tienda = [];

    public array $categorias = [];

    public array $programaciones = [];

    public array $destinos = [];

    public array $agencias = [];

    public array $sugerencias = [];

    public array $origenes = [];

    public array $estadosDestino = [];

    public function mount(HomeService $home): void
    {
        if (TiendaAgencia::id() !== null) {
            $this->tienda = $home->agencia(TiendaAgencia::id());
            $this->destinos = $this->tienda['destinos_destacados'];

            return;
        }

        $this->categorias = PaqueteCategoria::searchHome();

        try {

            $ofertas = OfertaPublica::searchStore(perPage: 12)->items();

            $this->programaciones = OfertaCardResource::collection($ofertas)->resolve();

            $this->destinos = $home->destinos(12);

            $this->agencias = $home->agencias(20);

            $this->origenes = OfertaPublica::origenes();
            $this->estadosDestino = Destino::estadosDisponibles(OfertaPublica::publicadas());

        } catch (QueryException $e) {
            report($e);
        }

        $this->sugerencias = $this->armarSugerencias();
    }

    private function armarSugerencias(): array
    {
        return [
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
                'url' => route('programaciones.show', [
                    'programacion_id' => $programacion['slug'] ?? $programacion['id'],
                    'opcion' => $programacion['oferta_id'],
                ]),
            ], $this->programaciones),
            ...array_map(fn (array $agencia) => [
                'tipo' => 'Agencia',
                'nombre' => $agencia['nombre'],
                'detalle' => 'Agencia de turismo',
                'url' => route('agencias.show', ['agencia_slug' => $agencia['slug']]),
            ], $this->agencias),
        ];
    }

    public function render()
    {
        if (TiendaAgencia::id() !== null) {
            abort_unless(($this->tienda['agencia']['id'] ?? null) === TiendaAgencia::id(), 404);

            return view('livewire.agencias.home-agencia', [
                'agencia' => $this->tienda['agencia'],
                'agencia_id' => TiendaAgencia::id(),
                'banner' => $this->tienda['banner_home'],
                'viajes' => $this->tienda['proximos_viajes'],
                'destacado' => $this->tienda['banner_destacado'],
                'destinos' => $this->tienda['destinos_destacados'],
                'valoraciones' => $this->tienda['valoraciones'],
                'errorCarga' => '',
            ]);
        }

        return view('livewire.home');
    }
}
