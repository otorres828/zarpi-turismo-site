<?php

namespace App\Livewire\Perfil;

use App\Livewire\Concerns\ConTienda;
use App\Models\Reserva;
use App\Support\TiendaAgencia;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.home')]
class MisReservas extends Component
{
    use ConTienda;
    use WithPagination;

    #[Url(except: '')]
    public string $estado = '';

    public function updatedEstado(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $estados = collect(Reserva::ETIQUETAS_ESTADO)
            ->except([
                Reserva::ESTADO_PAGO_NUEVO,
                Reserva::ESTADO_PAGO_REPROGRAMADO,
                Reserva::ESTADO_PAGO_REEMBOLSADO,
                Reserva::ESTADO_PAGO_FALLIDO,
            ])
            ->all();
        $estadoActivo = array_key_exists($this->estado, $estados) ? $this->estado : '';

        // La relación del usuario comprueba propiedad; el when añade la agencia solo dentro de su dominio.
        $reservas = Auth::guard('web')->user()->reservas()
            ->when(TiendaAgencia::id() !== null, fn ($query) => $query->where('agencia_id', TiendaAgencia::id()))
            ->select(['id', 'codigo_referencia', 'snapshot_json', 'estado_pago', 'fecha_compra', 'monto_total'])
            ->whereIn('estado_pago', array_keys($estados))
            ->when($estadoActivo !== '', fn ($query) => $query->where('estado_pago', $estadoActivo))
            ->orderByDesc('fecha_compra')
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.perfil.mis-reservas', compact('reservas', 'estados', 'estadoActivo'));
    }
}
