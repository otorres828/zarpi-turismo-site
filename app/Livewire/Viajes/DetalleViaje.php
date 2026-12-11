<?php

namespace App\Livewire\Viajes;

use App\Http\Resources\DetalleViajeResource;
use App\Livewire\Concerns\ConTienda;
use App\Models\OfertaPublica;
use App\Models\TipoCambio;
use App\Services\CotizacionService;
use App\Support\SeleccionSalida;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.home')]
class DetalleViaje extends Component
{
    use ConTienda;

    #[Locked]
    public string $programacionId;

    #[Locked]
    public array $cotizacion = [];

    #[Locked]
    public array $detalle = [];

    #[Locked]
    public string $errorCotizacion = '';

    #[Locked]
    #[Url(as: 'opcion')]
    public mixed $paqueteId = null;

    #[Locked]
    #[Url(as: 'paquete')]
    public mixed $paqueteAnterior = null;

    #[Locked]
    public bool $mostrarViajeros = false;

    public bool $mostrarLogin = false;

    public $cantidad = 1;

    // Estado de esta pantalla: una carga nueva empieza sin paquetes seleccionados.
    #[Locked]
    public array $seleccion = [];

    #[Locked]
    public string $mensajeSeleccion = '';

    public function mount(string $programacion_id): void
    {
        $this->programacionId = $programacion_id;

        $opcion = $this->paqueteId ?? $this->paqueteAnterior ?? '';

        abort_unless(is_string($opcion) || is_int($opcion), 404);

        $this->paqueteId = (string) $opcion;

        $this->cargarCotizacion();
        $this->recordarOrigen();
    }

    private function recordarOrigen(): void
    {
        if (! Auth::guard('web')->check()) {
            session()->put('url.intended', route('programaciones.show', ['programacion_id' => $this->programacionId, 'opcion' => $this->paqueteId]));
        }
    }

    public function cargarCotizacion(): void
    {
        $servicio = app(CotizacionService::class);
        $respuesta = $servicio->obtenerDetalleViaje($this->programacionId);

        abort_if($respuesta['estado'] === 404, 404);

        $this->errorCotizacion = $respuesta['mensaje'];
        $this->cotizacion = $respuesta['datos'];
        $this->detalle = [];

        if ($this->cotizacion === []) {
            return;
        }

        $this->detalle = DetalleViajeResource::make($this->cotizacion)->resolve();
        $this->detalle['paquetes'] = collect($this->detalle['paquetes'] ?? [])
            ->keyBy('id')
            ->all();

        if ($this->paqueteId === '') {
            $this->paqueteId = (string) collect($this->detalle['paquetes'])
                ->sortBy('precio')
                ->keys()
                ->first();
        }

        abort_unless(isset($this->detalle['paquetes'][$this->paqueteId]), 404);
    }

    #[On('cliente-autenticado-reserva')]
    public function continuar(): void
    {
        if (! $this->actualizarVentasWeb()) {
            return;
        }

        if ($this->seleccion === []) {
            return;
        }

        if (! Auth::guard('web')->check()) {
            $this->mostrarLogin = true;

            return;
        }

        // La selección se entrega a la sesión únicamente al pasar al siguiente paso.
        session()->put('turismo.selecciones.'.$this->detalle['id'], $this->seleccion);
        $this->mostrarLogin = false;
        $this->mostrarViajeros = true;
    }

    public function seleccionarPaquete(string $id): void
    {
        abort_unless(isset($this->detalle['paquetes'][$id]), 404);
        $this->paqueteId = $id;
        $this->recordarOrigen();
        $this->cantidad = 1;
        $this->resetValidation('cantidad');
    }

    public function agregar(): void
    {
        if (! $this->actualizarVentasWeb()) {
            return;
        }

        abort_unless(isset($this->detalle['paquetes'][$this->paqueteId]), 404);
        $id = $this->paqueteId;
        $paquete = $this->detalle['paquetes'][$id];
        $campo = 'cantidad';
        $this->validate([$campo => 'required|integer|min:1|max:99'], [
            $campo.'.required' => 'Indica cuántos paquetes quieres añadir.',
            $campo.'.integer' => 'La cantidad debe ser un número entero.',
            $campo.'.min' => 'Selecciona al menos un paquete.',
            $campo.'.max' => 'Puedes añadir hasta 99 unidades de este paquete.',
        ]);

        $seleccion = $this->seleccion;
        $cantidad = ($seleccion[$id] ?? 0) + (int) $this->cantidad;
        if ($cantidad > 99) {
            throw ValidationException::withMessages([$campo => 'El máximo es de 99 unidades por paquete.']);
        }

        $personas = collect(SeleccionSalida::lineas($seleccion, $this->detalle))->sum('personas');
        if ($personas + (int) $this->cantidad * (int) $paquete['personas_incluidas'] > (int) $this->detalle['cupos_disponibles']) {
            throw ValidationException::withMessages([$campo => 'La selección supera los cupos disponibles.']);
        }

        $seleccion[$id] = $cantidad;
        $this->seleccion = $seleccion;
        $this->cantidad = 1;
        $this->mensajeSeleccion = $paquete['nombre'].' añadido a tu selección.';
    }

    public function quitar(string $id): void
    {
        abort_unless(isset($this->detalle['paquetes'][$id]), 404);
        $seleccion = $this->seleccion;
        unset($seleccion[$id]);
        $this->seleccion = $seleccion;
        $this->mensajeSeleccion = '';
        $this->resetValidation('cantidad');
    }

    private function actualizarVentasWeb(): bool
    {
        if ($this->detalle === []) {
            return false;
        }

        $abiertas = OfertaPublica::publicadas()
            ->where('salida.id', $this->detalle['id'])
            ->where('salida.habilitar_ventas', true)
            ->exists();

        $this->detalle['habilitar_ventas'] = $abiertas;

        return $abiertas;
    }

    public function render()
    {
        $paquetes = $this->detalle['paquetes'] ?? [];
        $carrito = SeleccionSalida::lineas($this->seleccion, $this->detalle);
        $fuente = $this->detalle['tipo_cambio'] ?? 'bcv_usd';
        $cambio = $this->detalle === [] ? null : TipoCambio::vigente()?->valorPara($fuente);

        return view('livewire.viajes.detalle', [
            'cambio' => $cambio,
            'referenciaCambio' => TipoCambio::FUENTES[$fuente] ?? null,
            'paquete' => $paquetes[$this->paqueteId] ?? null,
            'carrito' => $carrito,
            'totalCentavos' => collect($carrito)->sum(fn ($linea) => $linea['cantidad'] * $linea['precio_centavos']),
        ]);
    }
}
