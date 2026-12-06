<?php

namespace App\Livewire\Programaciones;

use App\Support\ProgramacionCatalogo;
use App\Support\SeleccionSalida;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.home')]
class Detalle extends Component
{
    #[Locked]
    public string $slug;

    #[Locked]
    public array $programacion;

    #[Locked]
    public int $indiceInicial = 0;

    public array $cantidades = [];

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        $this->programacion = ProgramacionCatalogo::buscar($slug);
        $ids = array_keys($this->programacion['paquetes']);
        $solicitado = request()->query('paquete');
        $inicial = in_array($solicitado, $ids, true) ? $solicitado : ($this->programacion['paquete_inicial'] ?? null);
        $this->indiceInicial = (int) array_search($inicial, $ids, true);
        $this->cantidades = array_fill_keys($ids, 1);
    }

    public function agregar(string $id): void
    {
        $paquete = $this->programacion['paquetes'][$id] ?? null;
        abort_unless($paquete, 404);
        $campo = 'cantidades.'.$id;
        $this->validate([$campo => 'required|integer|min:1|max:99'], [
            $campo.'.required' => 'Indica cuántos paquetes quieres añadir.',
            $campo.'.integer' => 'La cantidad debe ser un número entero.',
            $campo.'.min' => 'Selecciona al menos un paquete.',
            $campo.'.max' => 'Puedes añadir hasta 99 unidades de este paquete.',
        ]);

        $seleccion = SeleccionSalida::cantidades($this->slug, $this->programacion['paquetes']);
        $cantidad = ($seleccion[$id] ?? 0) + (int) $this->cantidades[$id];
        if ($cantidad > 99) {
            throw ValidationException::withMessages([$campo => 'El máximo es de 99 unidades por paquete.']);
        }

        $seleccion[$id] = $cantidad;
        session()->put('turismo.selecciones.'.$this->slug, $seleccion);
        $this->cantidades[$id] = 1;
        session()->flash('carrito_mensaje', $paquete['nombre'].' añadido a tu selección.');
    }

    public function quitar(string $id): void
    {
        abort_unless(array_key_exists($id, $this->programacion['paquetes']), 404);
        $seleccion = SeleccionSalida::cantidades($this->slug, $this->programacion['paquetes']);
        unset($seleccion[$id]);
        session()->put('turismo.selecciones.'.$this->slug, $seleccion);
        session()->forget('turismo.viajeros.'.$this->slug.'.'.$id);
    }

    public function render()
    {
        $cantidades = SeleccionSalida::cantidades($this->slug, $this->programacion['paquetes']);
        $carrito = SeleccionSalida::lineas($cantidades, $this->programacion);
        $relacionadas = collect(ProgramacionCatalogo::salidas())
            ->filter(fn (array $salida) => $salida['slug'] !== $this->slug && ! empty($salida['paquetes']))
            ->sortByDesc(fn (array $salida) => $salida['destino'] === $this->programacion['destino'])
            ->take(3)->values()->all();

        return view('livewire.programaciones.detalle', [
            'carrito' => $carrito,
            'relacionadas' => $relacionadas,
            'totalCentavos' => collect($carrito)->sum(fn ($linea) => $linea['cantidad'] * $linea['precio_centavos']),
        ]);
    }
}
