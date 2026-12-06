<?php

namespace App\Livewire\Viajes;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.home')]
class ExplorarExperiencias extends Component
{
    #[Url(except: 'programaciones')]
    public string $tipo = 'programaciones';

    #[Url]
    public string $destino = '';

    #[Url]
    public string $agencia = '';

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
        $this->tipo = in_array($this->tipo, ['programaciones', 'destinos', 'agencias'], true) ? $this->tipo : 'programaciones';
        $this->categorias = config('home-turismo.categorias', []);
        $this->programaciones = config('home-turismo.programaciones', []);
        $this->destinos = array_map(fn (array $destino) => [...$destino, 'imagen_url' => asset($destino['imagen'])], config('home-turismo.destinos', []));
        $this->agencias = array_map(fn (array $agencia) => [...$agencia, 'logo_url' => asset($agencia['logo_url'])], config('home-turismo.agencias', []));
    }

    public function aplicarFiltros(): void
    {
        $this->tipo = in_array($this->tipo, ['programaciones', 'destinos', 'agencias'], true) ? $this->tipo : 'programaciones';
        if ($this->precioHasta !== '' && (! is_numeric($this->precioHasta) || (float) $this->precioHasta < 0)) {
            $this->precioHasta = '';
        }
        $this->categoriasSeleccionadas = array_values(array_intersect($this->categoriasSeleccionadas, array_column($this->categorias, 'id')));
    }

    public function limpiarFiltros(): void
    {
        $this->destino = '';
        $this->agencia = '';
        $this->categoriasSeleccionadas = [];
        $this->precioHasta = '';
        $this->mes = '';
        $this->busqueda = '';
    }

    public function render()
    {
        return view('livewire.viajes.explorar', [
            'resultados' => $this->resultadosFiltrados(),
            'titulo' => match ($this->tipo) {
                'destinos' => 'Lugares para descubrir',
                'agencias' => 'Agencias que te llevan',
                default => 'Próximas experiencias',
            },
        ]);
    }

    protected function resultadosFiltrados(): array
    {
        return match ($this->tipo) {
            'destinos' => array_values(array_filter($this->destinos, fn (array $destino) => $this->coincideDestino($destino))),
            'agencias' => array_values(array_filter($this->agencias, fn (array $agencia) => $this->coincideAgencia($agencia))),
            default => array_values(array_filter($this->programaciones, fn (array $programacion) => $this->coincideProgramacion($programacion))),
        };
    }

    protected function coincideProgramacion(array $programacion): bool
    {
        $destino = $this->buscarDestino($programacion['destino']);
        $texto = mb_strtolower(implode(' ', [$programacion['nombre'], $programacion['destino'], $programacion['agencia']]));

        return ($this->agencia === '' || (string) $programacion['agencia_id'] === $this->agencia)
            && ($this->destino === '' || ($destino && (string) $destino['id'] === $this->destino))
            && ($this->categoriasSeleccionadas === [] || in_array($programacion['categoria'], $this->categoriasSeleccionadas, true))
            && ($this->precioHasta === '' || (float) $programacion['precio'] <= (float) $this->precioHasta)
            && ($this->mes === '' || $this->mesDeFecha($programacion['fecha']) === (int) $this->mes)
            && ($this->busqueda === '' || str_contains($texto, mb_strtolower(trim($this->busqueda))));
    }

    protected function coincideDestino(array $destino): bool
    {
        $programaciones = $this->programacionesDelDestino($destino);
        $filtrosDeExperiencia = $this->categoriasSeleccionadas !== [] || $this->precioHasta !== '' || $this->mes !== '';

        return ($this->agencia === '' || (string) $destino['agencia_id'] === $this->agencia)
            && ($this->destino === '' || (string) $destino['id'] === $this->destino)
            && (! $filtrosDeExperiencia || count(array_filter($programaciones, fn (array $programacion) => $this->coincideProgramacion($programacion))) > 0)
            && ($this->busqueda === '' || str_contains(mb_strtolower($destino['nombre'].' '.$destino['estado'].' '.$destino['agencia']), mb_strtolower(trim($this->busqueda))));
    }

    protected function coincideAgencia(array $agencia): bool
    {
        $programaciones = array_filter($this->programaciones, fn (array $programacion) => (string) $programacion['agencia_id'] === (string) $agencia['id']);
        $filtrosDeExperiencia = $this->destino !== '' || $this->categoriasSeleccionadas !== [] || $this->precioHasta !== '' || $this->mes !== '';

        return ($this->agencia === '' || (string) $agencia['id'] === $this->agencia)
            && (! $filtrosDeExperiencia || count(array_filter($programaciones, fn (array $programacion) => $this->coincideProgramacion($programacion))) > 0)
            && ($this->busqueda === '' || str_contains(mb_strtolower($agencia['nombre']), mb_strtolower(trim($this->busqueda))));
    }

    protected function programacionesDelDestino(array $destino): array
    {
        return array_values(array_filter($this->programaciones, fn (array $programacion) => str_contains(mb_strtolower($programacion['destino']), mb_strtolower($destino['nombre']))));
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