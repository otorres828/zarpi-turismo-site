<?php

namespace App\Livewire\Viajes;

use App\Support\ProgramacionCatalogo;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.home')]
class Resultados extends Component
{
    #[Url(except: 1)]
    public int $pagina = 1;

    #[Url(as: 'destino')]
    public array $destinosSeleccionados = [];

    #[Url(as: 'agencia')]
    public array $agenciasSeleccionadas = [];

    #[Url]
    public array $categoriasSeleccionadas = [];

    #[Url]
    public string $precioHasta = '';

    #[Url]
    public string $mes = '';

    #[Url]
    public string $busqueda = '';

    public array $programaciones = [];
    public array $destinos = [];
    public array $agencias = [];
    public array $categorias = [];

    public function mount(): void
    {
        // Los enlaces del catálogo también pueden enviar un solo ID.
        $consulta = request()->query();
        $this->destinosSeleccionados = (array) ($consulta['destino'] ?? []);
        $this->agenciasSeleccionadas = (array) ($consulta['agencia'] ?? []);

        $this->categorias = config('home-turismo.categorias', []);
        $this->programaciones = ProgramacionCatalogo::ofertas(ProgramacionCatalogo::salidas());
        $this->destinos = config('home-turismo.destinos', []);
        $this->agencias = config('home-turismo.agencias', []);
    }

    public function updated(string $propiedad): void
    {
        $filtro = explode('.', $propiedad, 2)[0];
        if (! in_array($filtro, ['destinosSeleccionados', 'agenciasSeleccionadas', 'categoriasSeleccionadas', 'precioHasta', 'mes', 'busqueda'], true)) {
            return;
        }

        if ($this->precioHasta !== '' && (! is_numeric($this->precioHasta) || (float) $this->precioHasta < 0)) {
            $this->precioHasta = '';
        }
        $this->categoriasSeleccionadas = array_values(array_intersect($this->categoriasSeleccionadas, array_column($this->categorias, 'id')));
        $this->pagina = 1;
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
    }

    public function render()
    {
        $resultados = $this->resultadosFiltrados();
        $totalResultados = count($resultados);
        $porPagina = 6;
        $totalPaginas = max(1, (int) ceil($totalResultados / $porPagina));
        $paginaActual = min(max(1, $this->pagina), $totalPaginas);
        $inicioResultado = $totalResultados > 0 ? (($paginaActual - 1) * $porPagina) + 1 : 0;
        $finResultado = min($paginaActual * $porPagina, $totalResultados);
        $paginaInicio = max(1, $paginaActual - 2);
        $paginaFin = min($totalPaginas, $paginaInicio + 4);
        $paginaInicio = max(1, $paginaFin - 4);

        return view('livewire.viajes.resultados', [
            'resultados' => array_slice($resultados, ($paginaActual - 1) * $porPagina, $porPagina),
            'totalResultados' => $totalResultados,
            'inicioResultado' => $inicioResultado,
            'finResultado' => $finResultado,
            'paginaActual' => $paginaActual,
            'totalPaginas' => $totalPaginas,
            'paginasVisibles' => range($paginaInicio, $paginaFin),
            'titulo' => 'Próximas experiencias',
            'filtros' => array_filter([
                'destino' => $this->destinosSeleccionados,
                'agencia' => $this->agenciasSeleccionadas,
                'categoriasSeleccionadas' => $this->categoriasSeleccionadas,
                'precioHasta' => $this->precioHasta,
                'mes' => $this->mes,
                'busqueda' => $this->busqueda,
            ], fn ($valor) => $valor !== '' && $valor !== []),
        ]);
    }

    protected function resultadosFiltrados(): array
    {
        return collect($this->programaciones)
            ->filter(fn (array $salida) => $this->coincideProgramacion($salida))
            ->groupBy('slug')
            ->map(fn ($ofertas) => $ofertas->sortBy('precio')->first())
            ->values()->all();
    }

    protected function coincideProgramacion(array $programacion): bool
    {
        $destino = $this->buscarDestino($programacion['destino']);
        $texto = mb_strtolower(implode(' ', [$programacion['nombre'], $programacion['nombre_paquete'], $programacion['destino'], $programacion['agencia']]));

        return ($this->agenciasSeleccionadas === [] || in_array((string) $programacion['agencia_id'], $this->agenciasSeleccionadas, true))
            && ($this->destinosSeleccionados === [] || ($destino && in_array((string) $destino['id'], $this->destinosSeleccionados, true)))
            && ($this->categoriasSeleccionadas === [] || in_array($programacion['categoria'], $this->categoriasSeleccionadas, true))
            && ($this->precioHasta === '' || $programacion['precio'] <= (float) $this->precioHasta)
            && ($this->mes === '' || $this->mesDeFecha($programacion['fecha']) === (int) $this->mes)
            && ($this->busqueda === '' || str_contains($texto, mb_strtolower(trim($this->busqueda))));
    }

    protected function buscarDestino(string $texto): ?array
    {
        foreach ($this->destinos as $destino) {
            if (str_contains(mb_strtolower($texto), mb_strtolower($destino['nombre']))) {
                return $destino;
            }
        }

        return null;
    }

    protected function mesDeFecha(string $fecha): int
    {
        $meses = ['ene' => 1, 'feb' => 2, 'mar' => 3, 'abr' => 4, 'may' => 5, 'jun' => 6, 'jul' => 7, 'ago' => 8, 'sep' => 9, 'oct' => 10, 'nov' => 11, 'dic' => 12];
        if (preg_match('/\b\d{1,2}\s+([[:alpha:]]{3})/u', mb_strtolower($fecha), $coincidencia) !== 1) {
            return 0;
        }

        return $meses[$coincidencia[1]] ?? 0;
    }
}
