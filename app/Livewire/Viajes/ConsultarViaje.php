<?php

namespace App\Livewire\Viajes;

use App\Models\Reserva;
use App\Services\ReservaService;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class ConsultarViaje extends Component
{
    public string $codigoReferencia = '';

    #[Locked]
    public array $reserva = [];

    #[Locked]
    public string $errorConsulta = '';

    #[Locked]
    public int $reintentarHasta = 0;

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
        $this->validate([
            'codigoReferencia' => ['required', 'string', 'max:255'],
        ], [
            'codigoReferencia.required' => 'Ingresa el localizador de reserva.',
            'codigoReferencia.max' => 'El localizador no puede superar los 255 caracteres.',
        ]);

        if ($this->reintentarHasta > time()) {
            $this->errorConsulta = 'Espera '.($this->reintentarHasta - time()).' segundos antes de reintentar.';

            return;
        }

        $respuesta = app(ReservaService::class)->consultarViaje($this->codigoReferencia);
        if ($respuesta['estado'] !== 200) {
            $this->errorConsulta = $respuesta['mensaje'];
            if ($respuesta['estado'] === 422) {
                $this->addError('codigoReferencia', implode(' ', $respuesta['errores']) ?: $respuesta['mensaje']);
            }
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
                unset($pasajero['qr']);
                unset($pasajero['google_wallet']);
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
                'codigo_referencia' => ['required', 'string'],
                'estado_pago' => ['required', 'integer', 'in:1,2,3,4,5,6,7'],
                'fecha_expiracion' => ['nullable', 'date'],
                'empresa.nombre' => ['required', 'string'],
                'empresa.servicio' => ['required', 'string'],
                'empresa.icono_transporte' => ['required', 'string'],
                'terminales.origen' => ['required', 'string'],
                'terminales.destino' => ['required', 'string'],
                'horarios.hora_salida' => ['required', 'string'],
                'horarios.hora_llegada' => ['required', 'string'],
                'horarios.fecha_salida' => ['required', 'date'],
                'horarios.fecha_llegada' => ['nullable', 'date'],
                'pasajeros' => ['present', 'array'],
                'pasajeros.*' => ['array'],
                'precios.monto_pasajes.usd' => ['required', 'numeric'],
                'precios.monto_pasajes.bs' => ['required', 'numeric'],
                'precios.descuento_aplicado.usd' => ['required', 'numeric'],
                'precios.descuento_aplicado.bs' => ['required', 'numeric'],
                'precios.tasa_servicio.usd' => ['required', 'numeric'],
                'precios.tasa_servicio.bs' => ['required', 'numeric'],
                'precios.monto_total.usd' => ['required', 'numeric'],
                'precios.monto_total.bs' => ['required', 'numeric'],
                'cupon' => ['nullable', 'array'],
                'cupon.codigo' => ['required_with:cupon', 'string'],
            ])->passes();
    }
}
