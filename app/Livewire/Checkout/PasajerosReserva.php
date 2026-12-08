<?php

namespace App\Livewire\Checkout;

use App\Models\Reserva;
use App\Services\PasajeroService;
use App\Services\ReservaService;
use App\Services\CuponService;
use App\Traits\TraitReserva;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('layouts.checkout')]
class PasajerosReserva extends Component
{
    use TraitReserva;

    #[Locked]
    public array $reserva = [];

    #[Locked]
    public string $errorResumen = '';

    public string $codigoCupon = '';


    #[Locked]
    public int $tarifaId;

    #[Locked]
    public int $reservaId;

    public function mount(int $programacion_tramo_id, int $reserva_id): void
    {
        $this->tarifaId = $programacion_tramo_id;
        $this->reservaId = $reserva_id;

        $reserva = $this->obtenerReservaVigente();

        if (! $reserva) {
            return;
        }

    }

    public function render()
    {
        return view('livewire.checkout.pasajeros-reserva', [
            'correoUsuario' => Auth::guard('web')->user()->email,
            'viajeros' => $this->reserva ? $this->cargarViajeros() : [],
        ]);
    }

    // Busca la reserva del usuario y comprueba que continúe disponible.
    // Si la reserva no esta disponible lo enviamos al detalle del viaje para que pueda iniciar una nueva reserva.
    private function obtenerReservaVigente(): ?Reserva
    {
        $reserva = Reserva::searchReserva(
            $this->tarifaId,
            $this->reservaId
        );

        if (
            $reserva->estado_pago !== Reserva::ESTADO_PAGO_NUEVO
            || $reserva->fecha_expiracion === null
            || $reserva->fecha_expiracion->lessThanOrEqualTo(now())
        ) {
            $this->redirectRoute('trip', [
                'programacion_tramo_id' => $this->tarifaId,
            ]);

            return null;
        }

        return $reserva;
    }

    // Aplica el cupón y sustituye el resumen únicamente cuando el CRM confirma la operación.
    public function aplicarCupon(): void
    {
        $this->codigoCupon = mb_strtoupper(preg_replace('/\s+/u', '', $this->codigoCupon));
        $this->resetValidation('codigoCupon');
        $this->validate([
            'codigoCupon' => ['required', 'string', 'max:255'],
        ]);

        if (! $this->obtenerReservaVigente()) {
            return;
        }

        $respuesta = app(CuponService::class)->aplicar($this->reservaId, $this->codigoCupon);
        if ($respuesta['estado'] !== 200) {
            $mensaje = implode(' ', $respuesta['errores']) ?: $respuesta['mensaje'];
            $this->addError('codigoCupon', $mensaje);
            if ($respuesta['estado'] !== 422) {
                $this->dispatch('error', mensaje: $mensaje);
            }

            return;
        }

        $datos = $respuesta['datos'];
        if (! $this->resumenCuponValido($datos, $this->reservaId, $this->tarifaId)) {
            $this->addError('codigoCupon', 'No pudimos actualizar el resumen. Intenta nuevamente.');

            return;
        }

        $this->reserva = $datos;
        $this->dispatch('cupon-aplicado');
        $this->dispatch('reserva-pasajeros-actualizados',
            reservaId: $this->reservaId,
            pasajeros: $datos['pasajeros'],
            cuposDisponibles: isset($datos['cupos_disponibles']) ? (int) $datos['cupos_disponibles'] : null,
        );
    }

    // Limpia el cupón solo después de confirmar su eliminación en el CRM.
    public function removerCupon(): void
    {
        $this->resetValidation('codigoCupon');
        if (! $this->obtenerReservaVigente()) {
            return;
        }

        $respuesta = app(CuponService::class)->remover($this->reservaId);
        if ($respuesta['estado'] !== 200) {
            $mensaje = implode(' ', $respuesta['errores']) ?: $respuesta['mensaje'];
            $this->addError('codigoCupon', $mensaje);
            if ($respuesta['estado'] !== 422) {
                $this->dispatch('error', mensaje: $mensaje);
            }
            return;
        }

        $datos = $respuesta['datos'];
        if (! $this->resumenCuponValido($datos, $this->reservaId, $this->tarifaId)) {
            $this->addError('codigoCupon', 'No pudimos actualizar el resumen. Intenta nuevamente.');
            return;
        }

        $this->reserva = $datos;
        $this->reset('codigoCupon');
        $this->dispatch('reserva-pasajeros-actualizados',
            reservaId: $this->reservaId,
            pasajeros: $datos['pasajeros'],
            cuposDisponibles: isset($datos['cupos_disponibles']) ? (int) $datos['cupos_disponibles'] : null,
        );
    }

    // Recarga manualmente el resumen comprobando antes que la reserva continúe vigente.
    public function cargarResumen(): void
    {
        if (! $this->obtenerReservaVigente()) {
            return;
        }

        $this->obtenerResumen();
    }

    // Consulta únicamente el resumen del CRM.
    private function obtenerResumen(): void
    {
        $this->reserva = [];
        $this->errorResumen = '';

        $respuesta = app(ReservaService::class)
            ->obtenerResumen($this->reservaId);

        if (
            $respuesta['estado'] !== 200
            || (int) ($respuesta['datos']['tarifa_id'] ?? 0) !== $this->tarifaId
            || (int) ($respuesta['datos']['reserva_id'] ?? 0) !== $this->reservaId
        ) {
            $this->errorResumen = 'No pudimos cargar el resumen de la reserva. Intenta nuevamente.';
            $this->dispatch('error', mensaje: $this->errorResumen);

            return;
        }

        $this->reserva = $respuesta['datos'];
        $this->dispatch('reserva-pasajeros-actualizados', reservaId: $this->reservaId, pasajeros: $this->reserva['pasajeros'] ?? [], cuposDisponibles: isset($this->reserva['cupos_disponibles']) ? (int) $this->reserva['cupos_disponibles'] : null);
    }

    #[On('agregar-pasajero')]
    public function agregarPasajero(int $viajeroId, ?bool $conAsiento = null): void
    {
        if (! $this->obtenerReservaVigente()) {
            return;
        }

        if (isset($this->reserva['cupos_disponibles']) && (int) $this->reserva['cupos_disponibles'] <= 0) {
            $this->dispatch('pasajero-seleccion-fallida', viajeroId: $viajeroId);
            $this->dispatch('error', mensaje: 'No quedan cupos disponibles para agregar otro pasajero.');

            return;
        }
        /** @var \App\Models\User $user */
        $user = Auth::guard('web')->user();
        $viajero = $user->viajeros()->whereKey($viajeroId)->where('estatus', 1)->firstOrFail();
        // Valor por defecto del contrato de transporte cuando el listado solo envía el ID.
        $conAsiento = $viajero->tipo_pasajero !== 'infante' || ($conAsiento ?? false);

        $respuesta = app(PasajeroService::class)
            ->agregarViajero(
                $this->reservaId,
                $viajeroId,
                $conAsiento
            );

        if ($respuesta['estado'] !== 200 || (int) ($respuesta['datos']['tarifa_id'] ?? 0) !== $this->tarifaId
            || (int) ($respuesta['datos']['reserva_id'] ?? 0) !== $this->reservaId) {

            $this->dispatch(
                'pasajero-seleccion-fallida',
                viajeroId: $viajeroId
            );

            $this->dispatch(
                'error',
                mensaje: $respuesta['mensaje']
                    ?: 'No pudimos agregar el pasajero a la reserva.'
            );

            return;
        }

        $this->reserva = $respuesta['datos'];
        $this->dispatch('reserva-pasajeros-actualizados', reservaId: $this->reservaId, pasajeros: $this->reserva['pasajeros'] ?? [], cuposDisponibles: isset($this->reserva['cupos_disponibles']) ? (int) $this->reserva['cupos_disponibles'] : null);
    }

    #[On('remover-pasajero')]
    public function removerPasajero(int $viajeroId): void
    {
        if (! $this->obtenerReservaVigente()) {
            return;
        }

        $pasaje = collect($this->reserva['pasajeros'] ?? [])
            ->firstWhere('viajero_id', $viajeroId);

        if (! $pasaje) {
            $this->dispatch('pasajero-seleccion-fallida', viajeroId: $viajeroId);

            return;
        }

        $respuesta = app(PasajeroService::class)
            ->removerViajero(
                $this->reservaId,
                (int) $pasaje['pasaje_id']
            );

        if ($respuesta['estado'] !== 200 || (int) ($respuesta['datos']['tarifa_id'] ?? 0) !== $this->tarifaId
            || (int) ($respuesta['datos']['reserva_id'] ?? 0) !== $this->reservaId) {

            $this->dispatch(
                'pasajero-seleccion-fallida',
                viajeroId: $viajeroId,
                seleccionado: true
            );

            $this->dispatch(
                'error',
                mensaje: $respuesta['mensaje']
                    ?: 'No pudimos remover el pasajero de la reserva.'
            );

            return;
        }

        $this->reserva = $respuesta['datos'];
        $this->dispatch('reserva-pasajeros-actualizados', reservaId: $this->reservaId, pasajeros: $this->reserva['pasajeros'] ?? [], cuposDisponibles: isset($this->reserva['cupos_disponibles']) ? (int) $this->reserva['cupos_disponibles'] : null);
    }

    // Vaciar en el CRM antes de abandonar la selección de pasajeros.
    public function vaciarReserva(): void
    {
        Reserva::searchReserva($this->tarifaId, $this->reservaId);
        $respuesta = app(ReservaService::class)->vaciar($this->reservaId, $this->tarifaId);
        
        if ($respuesta['estado'] !== 200) {
            $this->dispatch('error', mensaje: 'No pudimos cancelar el viaje. Intenta nuevamente.');

            return;
        }

        $this->reserva = $respuesta['datos'];


        $this->redirectRoute('results', [
            'origen' => $this->reserva['terminales']['origen'],
            'destino' => $this->reserva['terminales']['destino'],
            'fecha' => $this->reserva['horarios']['fecha_salida'],
        ]);
    }

    // Comprueba la reserva y los pasajeros; el siguiente paso de pago está pendiente.
    public function continuar(): void
    {
        if (! $this->obtenerReservaVigente()) {
            return;
        }

        if (empty($this->reserva['pasajeros'])) {
            $this->dispatch('error', mensaje: 'Selecciona al menos un pasajero para continuar.');

            return;
        }

        $pasajeros = $this->reserva['pasajeros'];
        if (count($pasajeros) === 1 && (reset($pasajeros)['tipo_pasajero'] ?? null) === 'infante') {
            $this->dispatch('error', mensaje: 'Un infante no puede viajar solo. Selecciona un acompañante para continuar.');

            return;
        }

        $adultos = 0;
        $infantesSinAsiento = 0;

        foreach ($pasajeros as $pasajero) {
            if (($pasajero['tipo_pasajero'] ?? null) === 'adulto') {
                $adultos++;
            }

            if (($pasajero['tipo_pasajero'] ?? null) === 'infante' && ! ($pasajero['con_asiento'] ?? false)) {
                $infantesSinAsiento++;
            }
        }

        if ($infantesSinAsiento > $adultos) {
            $this->dispatch('error', mensaje: 'Cada infante sin asiento debe viajar acompañado de un adulto que lo lleve en piernas o brazos. Selecciona un adulto por cada infante sin asiento para continuar.');

            return;
        }

        $this->redirectRoute('checkout.payment', [
            'programacion_tramo_id' => $this->tarifaId,
            'reserva_id' => $this->reservaId,
        ]);
    }

    protected function messages(): array
    {
        return [
            'required' => 'Completa este campo.',

            'max' => 'El valor supera la longitud permitida.',

        ];
    }
}
