<?php

namespace App\Livewire\Programaciones;

use App\Services\ProgramacionService;
use App\Support\ProgramacionCatalogo;
use App\Support\SeleccionSalida;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.home')]
class DetalleViaje extends Component
{
    #[Locked]
    public int $agencia;

    #[Locked]
    public array $programacion;

    #[Locked]
    public string $paqueteId;

    #[Locked]
    public bool $vistaGeneral;

    public $cantidad = 1;

    public function mount(ProgramacionService $servicio, int $agencia, string $programacion_id, ?string $paquete = null): void
    {
        $this->agencia = $agencia;
        $respuesta = $servicio->obtenerDetalleViaje($agencia, $programacion_id);
        $this->programacion = $servicio->prepararDetallePublicado($respuesta);
        // Los enlaces anteriores al detalle individual incluían el paquete en la consulta.
        $paqueteConsulta = request()->query('paquete');
        abort_unless($paqueteConsulta === null || is_string($paqueteConsulta), 404);
        $paquete ??= $paqueteConsulta;
        $this->vistaGeneral = $paquete === null;
        $id = $paquete ?? request()->query('opcion') ?? collect($this->programacion['paquetes'])->sortBy('precio')->keys()->first();
        abort_unless(is_scalar($id) && isset($this->programacion['paquetes'][$id]), 404);
        $this->paqueteId = (string) $id;
    }

    public function seleccionarPaquete(string $id): void
    {
        abort_unless($this->vistaGeneral && isset($this->programacion['paquetes'][$id]), 404);
        $this->paqueteId = $id;
        $this->cantidad = 1;
        $this->resetValidation('cantidad');
    }

    public function agregar(): void
    {
        $id = $this->paqueteId;
        $paquete = $this->programacion['paquetes'][$id];
        $campo = 'cantidad';
        $this->validate([$campo => 'required|integer|min:1|max:99'], [
            $campo.'.required' => 'Indica cuántos paquetes quieres añadir.',
            $campo.'.integer' => 'La cantidad debe ser un número entero.',
            $campo.'.min' => 'Selecciona al menos un paquete.',
            $campo.'.max' => 'Puedes añadir hasta 99 unidades de este paquete.',
        ]);

        $seleccion = SeleccionSalida::cantidades($this->programacion['id'], $this->programacion['paquetes']);
        $cantidad = ($seleccion[$id] ?? 0) + (int) $this->cantidad;
        if ($cantidad > 99) {
            throw ValidationException::withMessages([$campo => 'El máximo es de 99 unidades por paquete.']);
        }

        $seleccion[$id] = $cantidad;
        session()->put('turismo.selecciones.'.$this->programacion['id'], $seleccion);
        $this->cantidad = 1;
        session()->flash('carrito_mensaje', $paquete['nombre'].' añadido a tu selección.');
    }

    public function quitar(string $id): void
    {
        abort_unless(array_key_exists($id, $this->programacion['paquetes']), 404);
        $seleccion = SeleccionSalida::cantidades($this->programacion['id'], $this->programacion['paquetes']);
        unset($seleccion[$id]);
        session()->put('turismo.selecciones.'.$this->programacion['id'], $seleccion);
        session()->forget('turismo.viajeros.'.$this->programacion['id'].'.'.$id);
    }

    public function render()
    {
        $cantidades = SeleccionSalida::cantidades($this->programacion['id'], $this->programacion['paquetes']);
        $carrito = SeleccionSalida::lineas($cantidades, $this->programacion);
        $alternativas = collect(ProgramacionCatalogo::ofertas([$this->programacion]))
            ->reject(fn (array $oferta) => $oferta['paquete_id'] === $this->paqueteId)
            ->values()->all();

        return view('livewire.programaciones.detalle', [
            'carrito' => $carrito,
            'alternativas' => $alternativas,
            'paquete' => $this->programacion['paquetes'][$this->paqueteId],
            'totalCentavos' => collect($carrito)->sum(fn ($linea) => $linea['cantidad'] * $linea['precio_centavos']),
        ]);
    }
}
