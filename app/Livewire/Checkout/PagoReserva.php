<?php

namespace App\Livewire\Checkout;

use App\Models\Reserva;
use App\Services\ReservaService;
use App\Traits\TraitReserva;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.checkout')]
class PagoReserva extends Component
{
    use TraitReserva;

    #[Locked]
    public int $tarifaId;

    #[Locked]
    public int $reservaId;

    #[Locked]
    public array $reserva = [];

    #[Locked]
    public string $errorPago = '';

    #[Locked]
    public int $estadoError = 0;

    #[Locked]
    public bool $pagoReportado = false;

    #[Locked]
    public string $errorReporte = '';

    #[Locked]
    public int $reintentarHasta = 0;

    public function mount(int $programacion_tramo_id, int $reserva_id): void
    {
        $this->tarifaId = $programacion_tramo_id;
        $this->reservaId = $reserva_id;
        if (session()->has($this->claveConfirmacion())) {
            $this->pagoReportado = true;
            $this->redirectRoute('checkout.pending', ['reserva_id' => $this->reservaId]);
        }
    }

    public function render()
    {
        return view('livewire.checkout.pago-reserva');
    }

    // Descarta los datos anteriores y consulta únicamente las cuentas de esta reserva.
    public function cargarPago(): void
    {
        if ($this->pagoReportado) {
            return;
        }
        $this->reset('reserva', 'errorPago', 'estadoError');
        try {
            $reserva = Reserva::searchReserva($this->tarifaId, $this->reservaId);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $excepcion) {
            $this->estadoError = 404;
            $this->errorPago = 'Esta reserva ya no está disponible.';

            return;
        }
        if ($reserva->estado_pago !== Reserva::ESTADO_PAGO_NUEVO || ! $reserva->fecha_expiracion?->isFuture()) {
            $this->redirectRoute('trip', ['programacion_tramo_id' => $this->tarifaId]);

            return;
        }

        $respuesta = app(ReservaService::class)->obtenerPago($this->reservaId);
        if ($respuesta['estado'] !== 200) {
            $this->estadoError = $respuesta['estado'];
            $this->errorPago = implode(' ', $respuesta['errores']) ?: $respuesta['mensaje'];

            return;
        }

        $datos = $respuesta['datos'];
        // La plataforma todavía no dispone de un flujo público de reporte.
        if (is_array($datos) && ($datos['pago'] ?? null) === []) {
            $this->errorPago = 'El pago de esta reserva todavía no está disponible por este medio.';

            return;
        }
        if (! is_array($datos) || ! $this->resumenCuponValido($datos, $this->reservaId, $this->tarifaId)
            || Validator::make($datos, [
                'fecha_expiracion' => ['required', 'date'],
                'pago.datos_bancarios' => ['present', 'array'],
                'pago.datos_bancarios.*.id' => ['required', 'integer', 'min:1', 'distinct'],
                'pago.datos_bancarios.*.tipo' => ['required', 'integer', 'in:1,2'],
                'pago.datos_bancarios.*.banco' => ['required', 'string'],
                'pago.datos_bancarios.*.nombre_titular' => ['required', 'string'],
                'pago.datos_bancarios.*.tipo_documento' => ['required', 'string'],
                'pago.datos_bancarios.*.numero_documento' => ['required', 'string'],
                'pago.datos_bancarios.*.numero_cuenta_telefono' => ['required', 'string'],
                'pago.datos_bancarios.*.tipo_cuenta' => ['nullable', 'string'],
                'empresa.nombre' => ['required', 'string'],
                'empresa.servicio' => ['required', 'string'],
                'empresa.icono_transporte' => ['required', 'string'],
                'terminales.origen' => ['required', 'string'],
                'terminales.destino' => ['required', 'string'],
                'horarios.hora_salida' => ['required', 'string'],
                'horarios.hora_llegada' => ['required', 'string'],
                'horarios.fecha_salida' => ['required', 'date'],
            ])->fails()) {
            $this->errorPago = 'No pudimos cargar los datos para pagar. Intenta nuevamente.';
            $this->estadoError = 503;

            return;
        }

        if (CarbonImmutable::parse($datos['fecha_expiracion'])->isPast()) {
            $this->redirectRoute('trip', ['programacion_tramo_id' => $this->tarifaId]);

            return;
        }

        $this->reserva = $datos;
    }

    // La respuesta mínima de reporte se conserva separada del resumen editable.
    public function reportarPago(?int $metodoPagoId, string $fechaPago, string $referenciaPago): void
    {
        if ($this->pagoReportado) {
            return;
        }

        $this->resetValidation();
        $this->errorReporte = '';
        if ($this->reintentarHasta > time()) {
            $this->errorReporte = 'Espera '.($this->reintentarHasta - time()).' segundos antes de reintentar.';

            return;
        }

        // Comprueba propiedad sin bloquear el reintento idempotente de una reserva pendiente.
        try {
            Reserva::searchReserva($this->tarifaId, $this->reservaId);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $excepcion) {
            $this->errorReporte = 'La reserva ya no está disponible.';

            return;
        }

        $datos = Validator::make([
            'metodo_pago_id' => $metodoPagoId,
            'fecha_pago' => $fechaPago,
            'referencia_pago' => $referenciaPago,
        ], [
            'metodo_pago_id' => ['required', 'integer', Rule::in(array_column($this->reserva['pago']['datos_bancarios'] ?? [], 'id'))],
            'fecha_pago' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.today()->subDays(7)->toDateString(), 'before_or_equal:today'],
            'referencia_pago' => ['required', 'string', 'max:255'],
        ], [
            'metodo_pago_id.required' => 'Selecciona una cuenta para reportar el pago.',
            'metodo_pago_id.in' => 'Selecciona una cuenta disponible para esta reserva.',
            'fecha_pago.required' => 'Selecciona la fecha del pago.',
            'fecha_pago.date_format' => 'Ingresa una fecha válida.',
            'fecha_pago.after_or_equal' => 'Selecciona una fecha de los últimos siete días.',
            'fecha_pago.before_or_equal' => 'La fecha de pago no puede ser futura.',
            'referencia_pago.required' => 'Ingresa la referencia del pago.',
            'referencia_pago.max' => 'La referencia no puede superar los 255 caracteres.',
        ])->validate();

        $respuesta = app(ReservaService::class)->reportarPago($this->reservaId, $datos['metodo_pago_id'], $datos['fecha_pago'], $datos['referencia_pago']);
        if ($respuesta['estado'] !== 200) {
            $this->errorReporte = $respuesta['mensaje'];
            foreach ($respuesta['errores'] as $campo => $mensajes) {
                foreach ((array) $mensajes as $mensaje) {
                    $this->addError($campo, $mensaje);
                }
            }
            $this->reintentarHasta = time() + (int) ($respuesta['reintentar_en'] ?? 0);

            return;
        }

        $confirmacion = $respuesta['datos'];
        if (! is_array($confirmacion) || (int) ($confirmacion['reserva_id'] ?? 0) !== $this->reservaId
            || (int) ($confirmacion['estado_pago'] ?? 0) !== 3
            || ! is_string($confirmacion['codigo_referencia'] ?? null) || trim($confirmacion['codigo_referencia']) === '') {
            $this->errorReporte = 'No pudimos verificar la respuesta. Reintenta con la misma cuenta y referencia.';

            return;
        }

        session()->put($this->claveConfirmacion(), \Illuminate\Support\Arr::only($confirmacion, ['reserva_id', 'codigo_referencia', 'telefono_empresa', 'estado_pago']));
        $this->pagoReportado = true;
        $this->dispatch('pago-reportado');
        $this->redirectRoute('checkout.pending', ['reserva_id' => $this->reservaId]);
    }

    private function claveConfirmacion(): string
    {
        return 'checkout-pago-pendiente.'.Auth::guard('web')->id().'.'.$this->reservaId;
    }

}
