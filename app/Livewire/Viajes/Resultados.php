<?php

namespace App\Livewire\Viajes;

use App\Services\CotizacionService;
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

    public function mount(): void
    {
        // Los enlaces del catálogo también pueden enviar un solo ID.
        $consulta = request()->query();
        $this->destinosSeleccionados = (array) ($consulta['destino'] ?? []);
        $this->agenciasSeleccionadas = (array) ($consulta['agencia'] ?? []);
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
        $this->categoriasSeleccionadas = array_values(array_intersect($this->categoriasSeleccionadas, array_column(config('home-turismo.categorias', []), 'id')));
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

    public function render(CotizacionService $servicio)
    {
        $filtros = array_filter([
            'destino' => $this->destinosSeleccionados,
            'agencia' => $this->agenciasSeleccionadas,
            'categoriasSeleccionadas' => $this->categoriasSeleccionadas,
            'precioHasta' => $this->precioHasta,
            'mes' => $this->mes,
            'busqueda' => trim($this->busqueda),
        ], fn ($valor) => $valor !== '' && $valor !== []);

        $respuesta = $servicio->obtenerResultados([...$filtros, 'pagina' => max(1, $this->pagina)]);
        $datos = $respuesta['datos'];
        $totalResultados = $datos['total'] ?? 0;
        $porPagina = $datos['por_pagina'] ?? 6;
        $paginaActual = $datos['pagina'] ?? 1;
        $totalPaginas = max(1, (int) ceil($totalResultados / $porPagina));
        $paginaInicio = max(1, min($paginaActual - 2, $totalPaginas - 4));
        $paginaFin = min($totalPaginas, $paginaInicio + 4);

        return view('livewire.viajes.resultados', [
            'resultados' => ProgramacionCatalogo::ofertas(array_map($servicio->prepararDetalle(...), $datos['salidas'] ?? [])),
            'destinos' => $datos['destinos'] ?? [],
            'agencias' => $datos['agencias'] ?? [],
            'categorias' => config('home-turismo.categorias', []),
            'errorCatalogo' => $respuesta['mensaje'],
            'totalResultados' => $totalResultados,
            'inicioResultado' => $totalResultados ? ($paginaActual - 1) * $porPagina + 1 : 0,
            'finResultado' => min($paginaActual * $porPagina, $totalResultados),
            'paginaActual' => $paginaActual,
            'totalPaginas' => $totalPaginas,
            'paginasVisibles' => range($paginaInicio, $paginaFin),
            'titulo' => 'Próximas experiencias',
            'filtros' => $filtros,
        ]);
    }
}
