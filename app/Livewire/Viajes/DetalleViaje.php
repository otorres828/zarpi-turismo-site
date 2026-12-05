<?php

namespace App\Livewire\Viajes;

use App\Services\CotizacionService;
use Illuminate\Support\Facades\Auth;
use App\Services\ReservaService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.checkout')]
class DetalleViaje extends Component
{
    #[Locked]
    public int $tarifaId;

    #[Locked]
    public array $detalle = [];

    #[Locked]
    public array $cotizacion = [];

    #[Locked]
    public string $errorCotizacion = '';

    #[Locked]
    public array $erroresCotizacion = [];

    public bool $mostrarLogin = false;

    public array $erroresReserva = [];

    public function mount(int $programacion_tramo_id): void
    {
        $this->tarifaId = $programacion_tramo_id;
        $this->cargarCotizacion();
    }

    public function render()
    {
        return view('livewire.viajes.detalle-viaje');
    }

    public function cargarCotizacion(): void
    {
        $this->detalle = [];
        $this->cotizacion = [];
        $this->errorCotizacion = '';
        $this->erroresCotizacion = [];

        $servicio = app(CotizacionService::class);

        $respuesta = $servicio->obtenerDetalleViaje($this->tarifaId);

        $this->errorCotizacion = $respuesta['mensaje'];
        $this->erroresCotizacion = $respuesta['errores'];

        if ($respuesta['datos'] !== []) {

            $this->cotizacion = $respuesta['datos'];

            $this->detalle = $servicio->prepararDetalle($this->cotizacion);

            $this->dispatch('cotizacion-cargada',
                origen: $this->detalle['terminal_origen'],
                destino: $this->detalle['terminal_destino'],
                fecha: $this->detalle['fecha_salida'],
                origenId: $this->cotizacion['origen']['id'],
                destinoId: $this->cotizacion['destino']['id'],
            );
        }
    }

    // Aplica la reserva en el CRM con un JWT generado a partir del usuario autenticado.
    public function continuar(): void
    {
        $this->resetValidation('reserva');
        $this->erroresReserva = [];

        if (! Auth::guard('web')->check()) {
            $this->mostrarLogin = true;

            return;
        }

        $this->mostrarLogin = false;

        $respuesta = app(ReservaService::class)->aplicar($this->tarifaId);

        if ($respuesta['estado'] !== 200) {
            $this->dispatch('error', mensaje: implode("\n", array_merge([$respuesta['mensaje']], $respuesta['errores'])));

            return;
        }

        $this->redirectRoute('checkout.passengers', [
            'programacion_tramo_id' => $this->tarifaId,
            'reserva_id' => $respuesta['datos']['reserva_id'],
        ]);
    }
}
