<?php

namespace App\Livewire\Programaciones;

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

    public array $cantidades = [];

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        $salida = collect(config('home-turismo.programaciones', []))
            ->first(fn (array $item) => str($item['nombre'])->slug()->toString() === $slug);
        abort_if($salida === null, 404);

        $this->programacion = $salida;
        $this->programacion['imagen_banner_url'] = asset($salida['imagen_banner_url'] ?? $salida['imagen_banner'] ?? $salida['imagen']);
        $this->cantidades = array_fill_keys(array_keys($salida['paquetes']), 1);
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

        $carrito = session('turismo.carrito', []);
        $clave = $this->slug.':'.$id;
        $cantidad = ($carrito[$clave]['cantidad'] ?? 0) + (int) $this->cantidades[$id];
        if ($cantidad > 99) {
            throw ValidationException::withMessages([$campo => 'Ya tienes unidades en el carrito. El máximo por paquete es 99.']);
        }

        $carrito[$clave] = [
            'slug' => $this->slug,
            'salida' => $this->programacion['nombre'],
            'paquete' => $paquete['nombre'],
            'cantidad' => $cantidad,
            'precio_centavos' => (int) round($paquete['precio'] * 100),
        ];
        session()->put('turismo.carrito', $carrito);
        $this->cantidades[$id] = 1;
        session()->flash('carrito_mensaje', $paquete['nombre'].' añadido al carrito.');
    }

    public function quitar(string $clave): void
    {
        $carrito = session('turismo.carrito', []);
        unset($carrito[$clave]);
        session()->put('turismo.carrito', $carrito);
    }

    public function render()
    {
        $carrito = session('turismo.carrito', []);

        return view('livewire.programaciones.detalle', [
            'carrito' => $carrito,
            'totalCentavos' => collect($carrito)->sum(fn ($linea) => $linea['cantidad'] * $linea['precio_centavos']),
        ]);
    }
}
