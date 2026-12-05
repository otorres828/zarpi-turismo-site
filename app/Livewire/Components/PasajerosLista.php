<?php

namespace App\Livewire\Components;

use App\Models\Reserva;
use App\Models\Viajero;
use App\Traits\TraitReserva;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class PasajerosLista extends Component
{
    use TraitReserva;

    #[Locked]
    public array $viajeros = [];

    #[Locked]
    public array $seleccionados = [];

    #[Locked]
    public ?int $viajeroProcesando = null;

    #[Locked]
    public ?int $viajeroIdEdicion = null;

    public bool $modalAbierto = false;

    public array $formulario = [];

    public array $asientosInfantes = [];

    #[Locked]
    public int $tarifaId;

    #[Locked]
    public int $reservaId;

    #[Locked]
    public array $pasajerosReserva = [];

    #[Locked]
    public ?int $cuposDisponibles = null;

    public function mount(int $tarifaId, int $reservaId, array $pasajerosReserva = [], ?int $cuposDisponibles = null): void {
        $this->tarifaId = $tarifaId;
        $this->reservaId = $reservaId;
        $this->pasajerosReserva = $pasajerosReserva;
        $this->cuposDisponibles = $cuposDisponibles;

        if (! $this->obtenerReservaVigente()) {
            return;
        }

        $this->formulario = $this->formularioVacio();

        $this->viajeros = $this->cargarViajeros();

        $this->cargarSeleccionados();
    }

    public function render()
    {
        return view('livewire.components.pasajeros-lista');
    }

    private function cargarSeleccionados(): void
    {
        foreach ($this->pasajerosReserva as $pasajero) {
            if (isset($pasajero['viajero_id']) && array_key_exists('con_asiento', $pasajero)) {
                $this->asientosInfantes[(int) $pasajero['viajero_id']] = (bool) $pasajero['con_asiento'];
            }
        }

        $this->seleccionados = collect($this->pasajerosReserva)
            ->pluck('viajero_id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->values()
            ->toArray();
    }

    // Busca la reserva del usuario y comprueba que continúe disponible.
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

    // Devuelve únicamente los viajeros seleccionados para esta reserva.
    public function pasajerosSeleccionados(): array
    {
        return array_values(array_filter(
            $this->viajeros,
            fn (array $viajero): bool => in_array(
                $viajero['id'],
                $this->seleccionados,
                true
            )
        ));
    }

    // Abre el modal para registrar un nuevo viajero.
    public function agregarPasajero(): void
    {
        if (! $this->obtenerReservaVigente()) {
            return;
        }

        $this->resetValidation();

        $this->viajeroIdEdicion = null;
        $this->formulario = $this->formularioVacio();
        $this->modalAbierto = true;
    }

    #[On('pasajero-seleccion-fallida')]
    public function revertirSeleccion(int $viajeroId, bool $seleccionado = false): void
    {
        $this->seleccionados = array_values(
            array_filter(
                $this->seleccionados,
                fn (int $id): bool => $id !== $viajeroId
            )
        );

        if ($seleccionado) {
            $this->seleccionados[] = $viajeroId;
        }

        $this->viajeroProcesando = null;
    }

    // Sincroniza la selección con los pasajeros confirmados en el resumen del CRM.
    #[On('reserva-pasajeros-actualizados')]
    public function sincronizarPasajeros(int $reservaId, array $pasajeros, ?int $cuposDisponibles = null): void
    {
        if ($reservaId !== $this->reservaId) {
            return;
        }

        $this->pasajerosReserva = $pasajeros;
        $this->cuposDisponibles = $cuposDisponibles;
        $this->cargarSeleccionados();
        $this->viajeroProcesando = null;
    }

    // Abre el modal con los datos del viajero seleccionado.
    public function editarPasajero(int $viajeroId): void
    {
        if (! $this->obtenerReservaVigente()) {
            return;
        }

        $viajero = $this->buscarViajeroUsuario($viajeroId);

        if ($this->viajeroRegistrado($viajeroId)) {
            $this->dispatch('error', mensaje: 'Desmarca al pasajero de la reserva antes de editarlo. Después de guardar sus datos, vuelve a seleccionarlo.');

            return;
        }

        $this->resetValidation();

        $this->viajeroIdEdicion = $viajero->id;

        $this->formulario = [
            'nombre' => $viajero->nombre,
            'apellido' => $viajero->apellido,
            'tipo' => $viajero->tipo_pasajero,
            'tipoDocumento' => (string) ($viajero->tipo_documento ?? '1'),
            'documento' => $viajero->documento_identidad ?? '',
            'fechaNacimiento' => $viajero->fecha_nacimiento?->format('Y-m-d') ?? '',
        ];

        $this->modalAbierto = true;
    }

    // Cierra el modal y restablece sus datos.
    public function cerrarModal(): void
    {
        $this->modalAbierto = false;
        $this->viajeroIdEdicion = null;
        $this->formulario = $this->formularioVacio();

        $this->resetValidation();
    }

    // Reglas para registrar o actualizar un viajero.
    private function reglasPasajero(): array
    {
        $reglas = [
            'formulario.nombre' => 'required|string|max:120',
            'formulario.apellido' => 'required|string|max:120',
            'formulario.tipo' => 'required|in:adulto,nino,infante',
            'formulario.fechaNacimiento' => 'required|date|before_or_equal:today',
        ];

        if (($this->formulario['tipo'] ?? '') === 'adulto') {
            $reglas['formulario.tipoDocumento'] = 'required|in:1,2,3,4';
            $reglas['formulario.documento'] = 'required|string|max:50';
        } else {
            $reglas['formulario.tipoDocumento'] = 'nullable|in:1,2,3,4';
            $reglas['formulario.documento'] = 'nullable|string|max:50';
        }

        return $reglas;
    }

    // Registra o actualiza el viajero en la base de datos.
    public function guardarPasajero(?array $formulario = null, ?int $viajeroId = null): array
    {
        if ($formulario !== null) {
            $this->formulario = $formulario;
            $this->viajeroIdEdicion = $viajeroId;
            $this->modalAbierto = true;
        }

        if (! $this->modalAbierto) {
            return [];
        }

        if (! $this->obtenerReservaVigente()) {
            return [];
        }

        if ($this->viajeroIdEdicion !== null && $this->viajeroRegistrado($this->viajeroIdEdicion)) {
            $this->dispatch('error', mensaje: 'Desmarca al pasajero de la reserva antes de guardar los cambios.');

            return [];
        }

        $this->formulario['nombre'] = trim(
            $this->formulario['nombre'] ?? ''
        );

        $this->formulario['apellido'] = trim(
            $this->formulario['apellido'] ?? ''
        );

        $this->formulario['documento'] = trim(
            $this->formulario['documento'] ?? ''
        );

        $this->validate($this->reglasPasajero());

        $documento = $this->formulario['documento'] !== ''
            ? $this->formulario['documento']
            : null;

        $datos = [
            'nombre' => $this->formulario['nombre'],
            'apellido' => $this->formulario['apellido'],
            'tipo_documento' => $this->formulario['tipoDocumento'] ?: null,
            'documento_identidad' => $documento,
            'documento_identidad_hash' => $documento
                ? $this->generarHashDocumento($documento)
                : null,
            'fecha_nacimiento' => $this->formulario['fechaNacimiento'],
            'tipo_pasajero' => $this->formulario['tipo'],
            'estatus' => 1,
        ];

        if ($this->viajeroIdEdicion !== null) {

            $viajero = $this->buscarViajeroUsuario(
                $this->viajeroIdEdicion
            );

            $viajero->update($datos);

        } else {

            /** @var \App\Models\User $user */
            $user = Auth::guard('web')->user();

            $viajero = $user
                ->viajeros()
                ->create($datos);
        }

        $viajeroLocal = [
            'id' => $viajero->id,
            'nombre' => $viajero->nombre,
            'apellido' => $viajero->apellido,
            'tipoDocumento' => $viajero->tipo_documento,
            'documento' => $viajero->documento_identidad,
            'fechaNacimiento' => $viajero->fecha_nacimiento?->format('Y-m-d'),
            'tipo' => $viajero->tipo_pasajero,
        ];
        $indice = array_search($viajero->id, array_column($this->viajeros, 'id'), true);
        if ($indice === false) {
            $this->viajeros[] = $viajeroLocal;
        } else {
            $this->viajeros[$indice] = $viajeroLocal;
        }

        $this->cerrarModal();

        return ['viajero' => $viajeroLocal];
    }

    // Marca o desmarca un viajero para esta reserva.
    public function seleccionarPasajero(int $viajeroId, ?bool $conAsiento = null): void
    {
        if ($this->viajeroProcesando !== null) {
            return;
        }

        if (! $this->obtenerReservaVigente()) {
            return;
        }

        $viajero = $this->buscarViajeroUsuario($viajeroId);
        $this->viajeroProcesando = $viajeroId;

        if ($conAsiento !== null && $viajero->tipo_pasajero === 'infante') {
            $this->asientosInfantes[$viajeroId] = $conAsiento;
        }

        if (in_array($viajeroId, $this->seleccionados, true)) {

            $this->seleccionados = array_values(
                array_filter(
                    $this->seleccionados,
                    fn (int $id): bool => $id !== $viajeroId
                )
            );

            $this->dispatch(
                'remover-pasajero',
                viajeroId: $viajeroId
            );

            return;
        }

        if ($this->cuposDisponibles !== null && $this->cuposDisponibles <= 0) {
            $this->viajeroProcesando = null;
            $this->dispatch('error', mensaje: 'No quedan cupos disponibles para agregar otro pasajero.');

            return;
        }

        $this->seleccionados[] = $viajeroId;

        $this->dispatch(
            'agregar-pasajero',
            viajeroId: $viajeroId,
            conAsiento: $viajero->tipo_pasajero !== 'infante' || (bool) ($this->asientosInfantes[$viajeroId] ?? false)
        );
    }

    // Desactiva el viajero sin eliminar físicamente su historial.
    public function eliminarPasajero(int $viajeroId): array
    {
        if (! $this->obtenerReservaVigente()) {
            return [];
        }

        $viajero = $this->buscarViajeroUsuario($viajeroId);

        $viajero->update([
            'estatus' => 0,
        ]);

        $this->seleccionados = array_values(
            array_filter(
                $this->seleccionados,
                fn (int $id): bool => $id !== $viajeroId
            )
        );

        $this->dispatch(
            'remover-pasajero',
            viajeroId: $viajeroId
        );

        $this->viajeros = array_values(array_filter($this->viajeros, function (array $viajero) use ($viajeroId): bool {
            return $viajero['id'] !== $viajeroId;
        }));

        $this->cerrarModal();

        return ['eliminado' => $viajeroId];
    }

    // Identifica viajeros cuyo pasaje ya contiene una copia de sus datos de identidad.
    private function viajeroRegistrado(int $viajeroId): bool
    {
        return collect($this->pasajerosReserva)->contains(function (array $pasajero) use ($viajeroId): bool {
            return (int) $pasajero['viajero_id'] === $viajeroId;
        });
    }

    // Busca un viajero asegurando que pertenezca al usuario autenticado.
    private function buscarViajeroUsuario(int $viajeroId): Viajero
    {
        /** @var \App\Models\User $user */
        $user = Auth::guard('web')->user();

        return $user
            ->viajeros()
            ->whereKey($viajeroId)
            ->where('estatus', 1)
            ->firstOrFail();
    }

    // Genera un hash normalizado del documento.
    private function generarHashDocumento(string $documento): string
    {
        $documento = mb_strtoupper(
            preg_replace('/[^A-Za-z0-9]/', '', $documento)
        );

        return hash('sha256', $documento);
    }

    protected function messages(): array
    {
        return [
            'required' => 'Completa este campo.',
            'max' => 'El valor supera la longitud permitida.',
            'before_or_equal' => 'La fecha de nacimiento no puede ser futura.',
            'date' => 'Ingresa una fecha válida.',
            'in' => 'Selecciona una opción válida.',
        ];
    }
}
