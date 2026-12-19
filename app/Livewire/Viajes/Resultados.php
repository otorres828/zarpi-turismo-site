<?php

namespace App\Livewire\Viajes;

use App\Http\Resources\OfertaCardResource;
use App\Livewire\Concerns\ConTienda;
use App\Models\OfertaPublica;
use App\Support\TiendaAgencia;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Renderless;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.home')]
class Resultados extends Component
{
    use ConTienda;

    #[Url(except: 1)]
    public int $pagina = 1;

    #[Url(as: 'origen', except: '')]
    public string $estadoOrigen = '';

    #[Url(as: 'estado_destino', except: '')]
    public string $estadoDestino = '';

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

    public array $origenes = [];

    public array $estadosDestino = [];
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
        $this->estadoOrigen = $this->normalizarOrigen($consulta['origen'] ?? $this->estadoOrigen);
        $this->destinosSeleccionados = (array) ($consulta['destino'] ?? $this->destinosSeleccionados);
        $this->agenciasSeleccionadas = (array) ($consulta['agencia'] ?? $this->agenciasSeleccionadas);

        $this->normalizarSelecciones();
        if ($this->cargarOpcionesFiltros()) {
            $this->applySearch();
        }
    }

    public function render()
    {
        return view('livewire.viajes.resultados', [
            'filtros' => array_filter([
                'origen' => $this->estadoOrigen,
                'estado_destino' => $this->estadoDestino,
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
                    'origen' => $this->estadoOrigen,
                    'estado_destino' => $this->estadoDestino,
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

    private function cargarOpcionesFiltros(bool $ajustarEstadoDestino = false): bool
    {
        try {
            $opciones = OfertaPublica::opcionesFiltros(
                $this->categoriasSeleccionadas,
                $this->agenciasSeleccionadas,
                $this->estadoOrigen,
                $this->estadoDestino,
                $ajustarEstadoDestino,
            );
            $this->origenes = $opciones['origenes'];
            $this->estadosDestino = $opciones['estadosDestino'];
            $this->estadoDestino = $opciones['estadoDestino'];
            $this->destinos = $opciones['destinos'];
            $this->agencias = $opciones['agencias'];
            $this->categorias = $opciones['categorias'];

            return true;
        } catch (QueryException $e) {
            report($e);
            $this->origenes = $this->estadosDestino = $this->destinos = $this->agencias = $this->categorias = [];
            $this->errorCatalogo = 'No pudimos cargar los filtros del catálogo. Intenta de nuevo en un momento.';

            return false;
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

        if (! in_array($campo, ['estadoOrigen', 'estadoDestino', 'destinosSeleccionados', 'agenciasSeleccionadas', 'categoriasSeleccionadas', 'precioHasta', 'mes', 'busqueda'], true)) {
            return;
        }

        if ($this->precioHasta !== '' && (! is_numeric($this->precioHasta) || (float) $this->precioHasta < 0)) {
            $this->precioHasta = '';
        }

        $this->normalizarSelecciones();
        if (in_array($campo, ['estadoOrigen', 'estadoDestino', 'categoriasSeleccionadas'], true)) {
            $this->agenciasSeleccionadas = [];
            $this->destinosSeleccionados = [];
        } elseif ($campo === 'agenciasSeleccionadas') {
            $this->destinosSeleccionados = [];
        }

        if (in_array($campo, ['estadoOrigen', 'estadoDestino', 'categoriasSeleccionadas', 'agenciasSeleccionadas'], true) && ! $this->cargarOpcionesFiltros(ajustarEstadoDestino: $campo === 'estadoOrigen')) {
            return;
        }

        $this->pagina = 1;
        $this->applySearch();
    }

    // El diálogo móvil consulta opciones sin cambiar el catálogo ni los filtros aplicados.
    #[Renderless]
    public function opcionesBorrador(
        array $categorias = [],
        array $agencias = [],
        string $estadoOrigen = '',
        string $estadoDestino = '',
        bool $ajustarEstadoDestino = false,
    ): array {
        try {
            return OfertaPublica::opcionesFiltros(
                $this->ids($categorias),
                $this->ids($agencias),
                $this->normalizarOrigen($estadoOrigen),
                mb_substr(trim($estadoDestino), 0, 255),
                $ajustarEstadoDestino,
            );
        } catch (QueryException $exception) {
            report($exception);

            return ['origenes' => [], 'estadosDestino' => [], 'categorias' => [], 'agencias' => [], 'destinos' => [], 'error' => 'No pudimos actualizar las opciones. Intenta de nuevo.'];
        }
    }

    // Aplicación atómica: no dispara los reinicios de padres sobre las selecciones del mismo borrador.
    public function aplicarFiltros(array $filtros): void
    {
        $this->estadoOrigen = $this->normalizarOrigen($filtros['estadoOrigen'] ?? '');
        $this->estadoDestino = is_string($filtros['estadoDestino'] ?? null) ? $filtros['estadoDestino'] : '';
        $this->categoriasSeleccionadas = (array) ($filtros['categoriasSeleccionadas'] ?? []);
        $this->agenciasSeleccionadas = (array) ($filtros['agenciasSeleccionadas'] ?? []);
        $this->destinosSeleccionados = (array) ($filtros['destinosSeleccionados'] ?? []);
        $this->normalizarSelecciones();
        $mes = $filtros['mes'] ?? '';
        $this->mes = is_scalar($mes) && ctype_digit((string) $mes) && (int) $mes >= 1 && (int) $mes <= 12 ? (string) $mes : '';
        $precio = $filtros['precioHasta'] ?? '';
        $this->precioHasta = is_scalar($precio) && is_numeric($precio) && (float) $precio >= 0 ? (string) $precio : '';
        $this->busqueda = is_string($filtros['busqueda'] ?? null) ? mb_substr(trim($filtros['busqueda']), 0, 255) : '';
        $this->pagina = 1;
        $this->errorCatalogo = '';

        if ($this->cargarOpcionesFiltros()) {
            $this->applySearch();
        }
    }

    public function limpiarFiltros(): void
    {
        $this->aplicarFiltros([]);
    }

    private function normalizarSelecciones(): void
    {
        $this->estadoOrigen = $this->normalizarOrigen($this->estadoOrigen);
        $this->estadoDestino = mb_substr(trim($this->estadoDestino), 0, 255);
        $this->categoriasSeleccionadas = $this->ids($this->categoriasSeleccionadas);
        $this->agenciasSeleccionadas = TiendaAgencia::id() === null ? $this->ids($this->agenciasSeleccionadas) : [];
        $this->destinosSeleccionados = $this->ids($this->destinosSeleccionados);
    }

    private function normalizarOrigen(mixed $origen): string
    {
        return TiendaAgencia::id() === null ? (string) ($this->ids((array) $origen)[0] ?? '') : '';
    }

    private function ids(array $valores): array
    {
        // No eliminamos IDs ajenos por intersección: deben producir cero resultados, no ampliar la búsqueda.
        return array_values(array_unique(array_map('intval', array_filter($valores,
            fn ($id) => (is_int($id) || is_string($id)) && ctype_digit((string) $id) && (int) $id > 0))));
    }
}
