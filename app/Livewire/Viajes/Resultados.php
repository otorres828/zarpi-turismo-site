<?php

namespace App\Livewire\Viajes;

use App\Http\Resources\OfertaCardResource;
use App\Livewire\Concerns\ConTienda;
use App\Models\OfertaPublica;
use App\Models\PaqueteCategoria;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.home')]
class Resultados extends Component
{
    use ConTienda;

    #[Url(except: 1)]
    public int $pagina = 1;

    #[Url(as: 'destino', except: [])]
    public array $destinosSeleccionados = [];

    #[Url(as: 'agencia', except: [])]
    public array $agenciasSeleccionadas = [];

    #[Url(except: [])]
    public array $categoriasSeleccionadas = [];

    #[Url(except: '')]
    public string $precioHasta = '';

    #[Url(except: '')]
    public string $mes = '';

    #[Url(except: '')]
    public string $busqueda = '';

    public string $titulo = 'Próximas experiencias';

    public array $resultados = [];

    public array $destinos = [];

    public array $agencias = [];

    public array $categorias = [];

    public int $totalResultados = 0;

    public int $porPagina = 6;

    public int $paginaActual = 1;

    public int $totalPaginas = 1;

    public int $inicioResultado = 0;

    public int $finResultado = 0;

    public string $errorCatalogo = '';

    public function mount(): void
    {
        $consulta = request()->query();
        $this->destinosSeleccionados = (array) ($consulta['destino'] ?? $this->destinosSeleccionados);
        $this->agenciasSeleccionadas = (array) ($consulta['agencia'] ?? $this->agenciasSeleccionadas);

        $this->cargarOpcionesFiltros();
        $this->applySearch();
    }

    public function render()
    {
        return view('livewire.viajes.resultados', [
            'filtros' => array_filter([
                'destino' => $this->destinosSeleccionados,
                'agencia' => $this->agenciasSeleccionadas,
                'categoriasSeleccionadas' => $this->categoriasSeleccionadas,
                'precioHasta' => $this->precioHasta,
                'mes' => $this->mes,
                'busqueda' => trim($this->busqueda),
            ], fn ($v) => $v !== '' && $v !== []),
        ]);
    }

    public function applySearch(): void
    {
        $this->errorCatalogo = '';

        try {
            $paginador = OfertaPublica::searchStore(
                search: trim($this->busqueda),
                filters: [
                    'destino' => $this->destinosSeleccionados,
                    'agencia' => $this->agenciasSeleccionadas,
                    'categorias' => $this->categoriasSeleccionadas,
                    'precio_hasta' => $this->precioHasta,
                    'mes' => $this->mes,
                ],
                perPage: $this->porPagina,
                page: max(1, $this->pagina),
            );

            // Si el usuario pidió una página mayor al total tras filtrar, reajustamos
            if ($this->pagina > 1 && $this->pagina > $paginador->lastPage()) {
                $this->pagina = $paginador->lastPage();
                $this->applySearch();

                return;
            }

            $this->resultados = OfertaCardResource::collection($paginador->items())->resolve();
            $this->totalResultados = $paginador->total();
            $this->paginaActual = $paginador->currentPage();
            $this->totalPaginas = max(1, $paginador->lastPage());
            $this->inicioResultado = $paginador->firstItem() ?? 0;
            $this->finResultado = $paginador->lastItem() ?? 0;
        } catch (QueryException $e) {
            report($e);
            $this->resultados = [];
            $this->totalResultados = 0;
            $this->errorCatalogo = 'No pudimos consultar las programaciones. Intenta de nuevo en un momento.';
        }
    }

    private function cargarOpcionesFiltros(): void
    {
        try {
            $opciones = OfertaPublica::opcionesFiltros();
            $this->destinos = $opciones['destinos'];
            $this->agencias = $opciones['agencias'];
            $this->categorias = PaqueteCategoria::searchHome();
        } catch (QueryException $e) {
            report($e);
            $this->errorCatalogo = 'No pudimos cargar los filtros del catálogo. Intenta de nuevo en un momento.';
        }
    }

    public function updated(string $propiedad): void
    {
        $campo = explode('.', $propiedad, 2)[0];

        if ($campo === 'pagina') {
            $this->pagina = max(1, $this->pagina);
            $this->applySearch();

            return;
        }

        if (! in_array($campo, ['destinosSeleccionados', 'agenciasSeleccionadas', 'categoriasSeleccionadas', 'precioHasta', 'mes', 'busqueda'], true)) {
            return;
        }

        if ($this->precioHasta !== '' && (! is_numeric($this->precioHasta) || (float) $this->precioHasta < 0)) {
            $this->precioHasta = '';
        }

        $categoriasValidas = array_column($this->categorias, 'id');
        $this->categoriasSeleccionadas = array_values(array_intersect($this->categoriasSeleccionadas, $categoriasValidas));

        $this->pagina = 1;
        $this->applySearch();
    }

    public function limpiarFiltros(): void
    {
        $this->destinosSeleccionados = [];
        $this->agenciasSeleccionadas = [];
        $this->categoriasSeleccionadas = [];
        $this->precioHasta = '';
        $this->mes = '';
        $this->busqueda = '';
        $this->pagina = 1;

        $this->applySearch();
    }
}
