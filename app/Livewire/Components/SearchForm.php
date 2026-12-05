<?php

namespace App\Livewire\Components;

use App\Models\ProgramacionTramoPrecio;
use App\Models\Terminal;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class SearchForm extends Component
{
    public string $origen = '';

    public string $destino = '';

    public string $fecha = '';

    #[Locked]
    public ?int $origenTerminalId = null;

    #[Locked]
    public ?int $destinoTerminalId = null;

    #[Locked]
    public array $origenOptions = [];

    #[Locked]
    public array $destinoOptions = [];

    // Inicializa la fecha y restaura los terminales recibidos al editar una búsqueda.
    public function mount(string $origen = '', string $destino = '', string $fecha = ''): void
    {
        $this->fecha = $fecha !== '' ? $fecha : (is_string(request('fecha')) ? request('fecha') : '');

        if ($origen !== '') {
            $this->origen = $origen;
            $this->buscarTerminalOrigen();
            $terminalOrigen = collect($this->origenOptions)->firstWhere('nombre', $origen);

            if ($terminalOrigen !== null) {
                $this->selectTerminalOrigen($terminalOrigen['id']);
                $terminalDestino = collect($this->destinoOptions)->firstWhere('nombre', $destino);

                if ($terminalDestino !== null) {
                    $this->selectTerminalDestino($terminalDestino['id']);
                }
            }
        }
    }

    // Presenta el formulario con las selecciones y opciones disponibles.
    public function render()
    {
        return view('livewire.components.search-form');
    }

    // Valida los terminales seleccionados y la fecha, y redirige a resultados con el querystring.
    public function search(): void
    {
        $this->validate([
            'origenTerminalId' => ['required', 'integer', 'min:1'],
            'destinoTerminalId' => ['required', 'integer', 'min:1', 'different:origenTerminalId'],
            'fecha' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
        ], [
            'origenTerminalId.required' => 'Selecciona un origen de las opciones.',
            'destinoTerminalId.required' => 'Selecciona un destino de las opciones.',
            'destinoTerminalId.different' => 'El destino debe ser diferente del origen.',
            'fecha.required' => 'Selecciona la fecha de salida.',
            'fecha.date_format' => 'Ingresa una fecha válida.',
            'fecha.after_or_equal' => 'La fecha de salida no puede ser anterior a hoy.',
        ]);

        $this->redirect(route('results', [
            'origen' => $this->origen,
            'destino' => $this->destino,
            'fecha' => $this->fecha,
            'minUsd' => 10,
            'maxUsd' => 100,
            'sort' => 'barato',
            'transporte' => 'autobus',
        ]), navigate: true);
    }

    // Carga los terminales de origen y destino, sus IDs y la fecha en el buscador del header
    // para que aparezcan seleccionados al pulsar «Editar» desde el detalle del viaje.
    #[On('cotizacion-cargada')]
    public function cargarSeleccion(string $origen, string $destino, string $fecha, int $origenId, int $destinoId): void
    {
        $this->origen = $origen;
        $this->destino = $destino;
        $this->fecha = $fecha;
        $this->origenTerminalId = $origenId;
        $this->destinoTerminalId = $destinoId;
        $this->origenOptions = [];
        $this->destinoOptions = [];
        $this->resetValidation();
    }

    // Busca orígenes al cambiar el texto del input y limpia la selección anterior.
    public function buscarTerminalOrigen(): void
    {
        $this->resetValidation(['origen', 'origenTerminalId', 'destino', 'destinoTerminalId']);
        $this->origenTerminalId = null;
        $this->destinoTerminalId = null;
        $this->destino = '';
        $this->destinoOptions = [];

        $texto = trim($this->origen);
        $this->origenOptions = mb_strlen($texto) >= 2 && mb_strlen($texto) <= 100
            ? $this->opcionesTerminales(ProgramacionTramoPrecio::searchOrigenHero($texto))
            : [];

        $this->dispatch('origen-options');
    }

    // Selecciona el origen pulsado en las opciones y carga los destinos de ese terminal.
    public function selectTerminalOrigen(int $id): void
    {
        $terminal = collect($this->origenOptions)->firstWhere('id', $id);

        if ($terminal === null) {
            return;
        }

        $this->resetValidation(['origen', 'origenTerminalId', 'destino', 'destinoTerminalId']);
        $this->origenTerminalId = $id;
        $this->origen = $terminal['nombre'];
        $this->origenOptions = [];
        $this->destinoTerminalId = null;
        $this->destino = '';
        $this->destinoOptions = $this->opcionesTerminales(ProgramacionTramoPrecio::searchDestinoHero($id));
    }

    /**
     * Sin ID: busca destinos por el texto escrito, limitados al origen seleccionado.
     * Con ID: selecciona un destino de las opciones y cierra su listado.
     * Requiere un origen seleccionado y descarta destinos iguales a ese origen.
     */
    public function selectTerminalDestino(?int $id = null): void
    {
        if ($this->origenTerminalId === null) {
            return;
        }

        $terminal = $id === null ? null : collect($this->destinoOptions)->firstWhere('id', $id);

        if ($id !== null && ($terminal === null || $id === $this->origenTerminalId)) {
            return;
        }

        $this->resetValidation(['destino', 'destinoTerminalId']);
        $this->destinoTerminalId = $id;

        if ($terminal !== null) {
            $this->destino = $terminal['nombre'];
            $this->destinoOptions = [];

            return;
        }

        $texto = trim($this->destino);
        $this->destinoOptions = ($texto === '' || mb_strlen($texto) >= 2) && mb_strlen($texto) <= 100
            ? $this->opcionesTerminales(ProgramacionTramoPrecio::searchDestinoHero($this->origenTerminalId, $texto))
            : [];

        $this->dispatch('destino-options');
    }

    // Prepara ID, nombre y estado de cada terminal para mostrar las opciones del buscador.
    protected function opcionesTerminales(Collection $terminales): array
    {
        return $terminales->map(function (Terminal $terminal) {
            return [
                'id' => $terminal->id,
                'nombre' => $terminal->nombre,
                'estado' => [
                    'nombre' => $terminal->estado?->nombre ?? '',
                ],
            ];
        })->all();
    }
}
