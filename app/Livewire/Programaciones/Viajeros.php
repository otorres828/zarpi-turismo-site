<?php

namespace App\Livewire\Programaciones;

use App\Support\ProgramacionCatalogo;
use App\Support\SeleccionSalida;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.home')]
class Viajeros extends Component
{
    #[Locked]
    public int $agencia;

    #[Locked]
    public int $programacionId;

    #[Locked]
    public string $slug;

    #[Locked]
    public array $lineas = [];

    public array $nombres = [];

    public function mount(int $agencia, string $slug): void
    {
        $this->agencia = $agencia;
        $this->slug = $slug;
        $this->lineas = $this->seleccionActual();
        if (! $this->lineas) {
            $this->redirectRoute('programaciones.show', ['agencia' => $this->agencia, 'slug' => $slug]);

            return;
        }

        $guardados = session('turismo.viajeros.'.$this->programacionId, []);
        foreach ($this->lineas as $id => $linea) {
            for ($i = 0; $i < $linea['personas']; $i++) {
                $this->nombres[$id][$i] = $guardados[$id][$i] ?? '';
            }
        }
    }

    public function guardar(): void
    {
        if (! $this->lineas || $this->lineas !== $this->seleccionActual()) {
            $this->redirectRoute('programaciones.show', ['agencia' => $this->agencia, 'slug' => $this->slug]);

            return;
        }

        $reglas = [];
        foreach ($this->lineas as $id => $linea) {
            for ($i = 0; $i < $linea['personas']; $i++) {
                $reglas["nombres.$id.$i"] = ['required', 'string', 'max:150'];
            }
        }

        $datos = $this->validate($reglas, [
            'required' => 'Escribe el nombre del viajero.',
            'max' => 'El nombre puede tener hasta 150 caracteres.',
        ]);
        session()->put('turismo.viajeros.'.$this->programacionId, $datos['nombres']);
        session()->flash('viajeros_guardados', 'Guardamos los viajeros de esta salida en tu sesión.');
    }

    private function seleccionActual(): array
    {
        $salida = ProgramacionCatalogo::buscar($this->agencia, $this->slug);
        $this->programacionId = $salida['id'];

        return SeleccionSalida::lineas(SeleccionSalida::cantidades((string) $salida['id'], $salida['paquetes']), $salida);
    }

    public function render()
    {
        return view('livewire.programaciones.viajeros');
    }
}
