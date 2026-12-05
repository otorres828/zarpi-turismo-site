<?php

namespace App\Livewire\Viajes;

use App\Models\Transporte;
use App\Services\ResultadosService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class Resultados extends Component
{
    public string $origen = '';

    public string $destino = '';

    public string $fecha = '';

    public string $minUsd = '10';

    public string $maxUsd = '100';

    public string $sort = 'barato';

    public string $transporte = 'autobus';

    #[Locked]
    public array $transports = [];

    #[Locked]
    public array $services = Transporte::SERVICIOS;

    #[Locked]
    public string $today = '';

    #[Locked]
    public array $trips = [];

    #[Locked]
    public bool $resultadosCargados = false;

    #[Locked]
    public bool $errorResultados = false;

    protected array $queryString = [
        'origen' => ['except' => ''],
        'destino' => ['except' => ''],
        'fecha' => ['except' => ''],
        'minUsd' => ['except' => '', 'alwaysShow' => true],
        'maxUsd' => ['except' => '', 'alwaysShow' => true],
        'sort' => ['except' => 'barato', 'alwaysShow' => true],
        'transporte' => ['except' => 'todos', 'alwaysShow' => true],
    ];

    public function mount(): void
    {
        $this->transports = Transporte::getTiposTransporte();
        $this->today = today()->toDateString();
        if ($this->minUsd !== '' && (! is_numeric($this->minUsd) || (float) $this->minUsd < 0)) {
            $this->minUsd = '10';
        }

        if ($this->maxUsd !== '' && (! is_numeric($this->maxUsd) || (float) $this->maxUsd < 0)) {
            $this->maxUsd = '100';
        }

        $this->fecha = $this->fecha ?: $this->today;
        $this->sort = in_array($this->sort, ['barato', 'rapido', 'temprano'], true) ? $this->sort : 'barato';
        $this->transporte = array_key_exists($this->transporte, $this->transports) ? $this->transporte : 'todos';
    }

    public function render()
    {
        return view('livewire.viajes.resultados');
    }

    // Consulta fuera de render para entregar primero la estructura de la página.
    public function cargarResultados(): void
    {
        $this->resetValidation('resultados');
        $this->trips = [];
        $this->errorResultados = false;
        try {
            $this->trips = app(ResultadosService::class)->obtenerResultados($this->origen, $this->destino, $this->fecha);
        } catch (\RuntimeException $excepcion) {
            $this->addError('resultados', $excepcion->getMessage());
            $this->errorResultados = true;
        } finally {
            $this->resultadosCargados = true;
        }
    }
}
