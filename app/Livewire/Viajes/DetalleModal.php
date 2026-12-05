<?php

namespace App\Livewire\Viajes;

use Livewire\Attributes\On;

class DetalleModal extends DetalleViaje
{
    // El modal consulta la cotización únicamente cuando el cliente pide ver detalles.
    public function mount(int $programacion_tramo_id = 0): void
    {
        $this->tarifaId = 0;
    }

    public function render()
    {
        return view('livewire.viajes.detalle-modal');
    }

    // Selecciona una tarifa desde resultados sin pasar por la página de detalle.
    public function seleccionar(int $tarifaId): void
    {
        abort_if($tarifaId < 1, 404);
        $this->tarifaId = $tarifaId;
        $this->continuar();
    }

    #[On('cliente-autenticado-reserva')]
    public function continuarAutenticado(): void
    {
        $this->continuar();
    }
}
