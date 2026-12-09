<?php

namespace App\Livewire\Perfil;

use App\Livewire\Concerns\ConTienda;
use App\Models\Reserva;
use App\Support\ImagenCatalogo;
use App\Support\TiendaAgencia;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.home')]
class DetalleReserva extends Component
{
    use ConTienda;

    #[Locked]
    public int $reservaId;

    public function mount(int $reserva): void
    {
        $this->reservaId = $reserva;
    }

    public function render()
    {
        // La relación del usuario comprueba propiedad; el when añade la agencia solo dentro de su dominio.
        $reserva = Auth::guard('web')->user()->reservas()
            ->when(TiendaAgencia::id() !== null, fn ($query) => $query->where('agencia_id', TiendaAgencia::id()))
            ->where('estado_pago', '!=', Reserva::ESTADO_PAGO_CANCELADO)
            ->with(['unidadesCompradas', 'pasajes' => fn ($query) => $query->orderBy('id'), 'tipoCambio'])
            ->findOrFail($this->reservaId);

        $paquetes = collect($reserva->snapshot_json['paquetes_comprados'] ?? []);
        $fuente = $reserva->tipo_cambio ?? 'bcv_usd';
        $pagos = $reserva->pagos()
            ->with('tipoCambio')
            ->leftJoin('datos_bancarios', 'datos_bancarios.id', '=', 'pagos_reservas.dato_bancario_id')
            ->select('pagos_reservas.tipos_cambios_id', 'pagos_reservas.tipo_pago', 'pagos_reservas.referencia_pago', 'pagos_reservas.fecha_pago',
                'pagos_reservas.monto_usd', 'pagos_reservas.estatus', 'datos_bancarios.banco')
            ->orderByDesc('pagos_reservas.id')->get();

        return view('livewire.perfil.detalle-reserva', [
            'reserva' => $reserva,
            'viaje' => $reserva->snapshot_json['programacion'] ?? [],
            'banners' => $this->bannersComprados($reserva, $paquetes),
            'paquetes' => $paquetes,
            'contenidos' => $paquetes->keyBy('programacion_paquete_id'),
            'unidades' => $reserva->unidadesCompradas->keyBy('id'),
            'cambio' => $reserva->tipoCambio?->valorPara($fuente),
            'fuente' => $fuente,
            'pagos' => $pagos,
        ]);
    }

    private function bannersComprados(Reserva $reserva, Collection $paquetes): Collection
    {
        $ofertas = $reserva->unidadesCompradas->pluck('programacion_paquete_id')
            ->concat($paquetes->pluck('programacion_paquete_id'))->filter()->unique();

        if ($ofertas->isEmpty() || ! $reserva->programacion_id || ! $reserva->agencia_id) {
            return collect();
        }

        return $reserva->getConnection()->table('programacion_paquetes')
            ->where('programacion_id', $reserva->programacion_id)
            ->whereIn('id', $ofertas)
            ->whereNotNull('imagen_banner')
            ->pluck('imagen_banner', 'id')
            ->map(fn ($archivo) => ImagenCatalogo::url('programaciones', $reserva->agencia_id, $archivo))
            ->filter();
    }
}
