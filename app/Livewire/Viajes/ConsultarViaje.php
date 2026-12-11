<?php

namespace App\Livewire\Viajes;

use App\Livewire\Concerns\ConTienda;
use App\Models\Reserva;
use App\Services\ReservaService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.home')]
class ConsultarViaje extends Component
{
    use ConTienda;

    public string $codigoReferencia = '';

    #[Locked]
    public array $reserva = [];

    #[Locked]
    public string $errorConsulta = '';

    #[Locked]
    public int $reintentarHasta = 0;

    public function mount(): void
    {
        if (Auth::guard('web')->check()) {
            $this->redirectRoute('mis-reservas.index', navigate: true);
        }
    }

    public function render()
    {
        return view('livewire.viajes.consultar-viaje');
    }

    public function consultar(): void
    {
        $this->reserva = [];
        $this->errorConsulta = '';
        $this->resetValidation();
        $this->codigoReferencia = mb_strtoupper(trim($this->codigoReferencia));

        if ($this->reintentarHasta > time()) {
            $this->errorConsulta = 'Espera '.($this->reintentarHasta - time()).' segundos antes de reintentar.';

            return;
        }

        $respuesta = app(ReservaService::class)->consultarViaje($this->codigoReferencia);
        
        if ($respuesta['estado'] === 422) {
            $this->addError('codigoReferencia', implode(' ', $respuesta['errores']) ?: $respuesta['mensaje']);

            return;
        }

        if ($respuesta['estado'] !== 200) {
            $this->errorConsulta = $respuesta['mensaje'];
            $this->reintentarHasta = time() + (int) ($respuesta['reintentar_en'] ?? 0);

            return;
        }

        $datos = $respuesta['datos'];
        if (! is_array($datos) || ! $this->resumenValido($datos)) {
            $this->errorConsulta = 'No pudimos cargar los datos de la reserva. Puedes reintentar.';

            return;
        }

        if ((int) $datos['estado_pago'] !== Reserva::ESTADO_PAGO_PAGADO) {
            foreach ($datos['pasajeros'] as &$pasajero) {
                unset($pasajero['qr'], $pasajero['google_wallet'], $pasajero['google_wallet_error'], $pasajero['localizador']);
            }
            unset($pasajero);
        }

        $this->reserva = $datos;
    }

    private function resumenValido(array $datos): bool
    {
        return ($datos['codigo_referencia'] ?? null) === $this->codigoReferencia
            && Validator::make($datos, [
                'reserva_id' => ['required', 'integer', 'min:1'],
                'estado_pago' => ['required', 'integer', Rule::in(array_keys(Reserva::ETIQUETAS_ESTADO))],
                'etiqueta_estado' => ['required', 'string'],
                'programacion.nombre' => ['required', 'string'],
                'programacion.fecha_salida' => ['nullable', 'date_format:Y-m-d'],
                'programacion.fecha_finalizacion' => ['nullable', 'date_format:Y-m-d'],
                'agencia.nombre' => ['nullable', 'string'],
                'destino.nombre' => ['nullable', 'string'],
                'precios.monto_total.usd' => ['required', 'numeric'],
                'pasajeros' => ['present', 'array'],
                'pasajeros.*' => ['array'],
            ])->passes();
    }
}
