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
    public string $slug;

    #[Locked]
    public array $lineas = [];

    public array $nombres = [];

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        $this->lineas = $this->seleccionActual();
        if (! $this->lineas) {
            $this->redirectRoute('programaciones.show', ['slug' => $slug]);

            return;
        }

        $guardados = session('turismo.viajeros.'.$slug, []);
        foreach ($this->lineas as $id => $linea) {
            for ($i = 0; $i < $linea['personas']; $i++) {
                $this->nombres[$id][$i] = $guardados[$id][$i] ?? '';
            }
        }
    }

    public function guardar(): void
    {
        if (! $this->lineas || $this->lineas !== $this->seleccionActual()) {
            $this->redirectRoute('programaciones.show', ['slug' => $this->slug]);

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
        session()->put('turismo.viajeros.'.$this->slug, $datos['nombres']);
        session()->flash('viajeros_guardados', 'Guardamos los viajeros de esta salida en tu sesión.');
    }

    private function seleccionActual(): array
    {
        $salida = ProgramacionCatalogo::buscar($this->slug);

        return SeleccionSalida::lineas(SeleccionSalida::cantidades($this->slug, $salida['paquetes']), $salida);
    }

    public function render()
    {
        return view('livewire.programaciones.viajeros');
    }
}
