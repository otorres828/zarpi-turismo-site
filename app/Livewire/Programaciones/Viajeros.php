<?php

namespace App\Livewire\Programaciones;

use App\Services\CotizacionService;
use App\Support\SeleccionSalida;
use Illuminate\Support\Facades\Auth;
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
    public array $lineas = [];

    public array $nombres = [];

    public function mount(int $agencia, int $programacion_id): void
    {
        abort_unless(Auth::guard('web')->check(), 403);
        $this->agencia = $agencia;
        $this->programacionId = $programacion_id;
        $this->lineas = $this->seleccionActual();
        if (! $this->lineas) {
            $this->redirectRoute('agencias.programaciones.show', ['agencia_id' => $this->agencia, 'programacion_id' => $this->programacionId]);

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
        abort_unless(Auth::guard('web')->check(), 403);
        if (! $this->lineas || $this->lineas !== $this->seleccionActual()) {
            $this->redirectRoute('agencias.programaciones.show', ['agencia_id' => $this->agencia, 'programacion_id' => $this->programacionId]);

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
        $servicio = app(CotizacionService::class);
        $respuesta = $servicio->obtenerDetalleViaje($this->agencia, (string) $this->programacionId);
        $salida = $servicio->prepararDetallePublicado($respuesta);

        return SeleccionSalida::lineas(SeleccionSalida::cantidades($this->programacionId, $salida['paquetes']), $salida);
    }

    public function render()
    {
        return view('livewire.programaciones.viajeros');
    }
}
