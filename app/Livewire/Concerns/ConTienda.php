<?php

namespace App\Livewire\Concerns;

use App\Support\TiendaAgencia;
use Livewire\Attributes\Locked;

/**
 * Impide reutilizar el estado de un componente Livewire en el dominio de otra tienda.
 * No reemplaza las consultas filtradas por usuario y agencia.
 */
trait ConTienda
{
    // Se conserva en el estado del componente y Locked impide editarlo desde el cliente.
    #[Locked]
    public ?int $tiendaOrigenId = null;

    public function mountConTienda(): void
    {
        // Livewire llama al hook del trait al montar: null en Zarpi o el ID de la agencia actual.
        $this->tiendaOrigenId = TiendaAgencia::id();
    }

    public function hydrateConTienda(): void
    {
        // En cada actualización comparamos el estado original con el dominio resuelto de nuevo.
        // Un cambio de agencia, incluso entre Zarpi (null) y una tienda, devuelve 404.
        abort_unless($this->tiendaOrigenId === TiendaAgencia::id(), 404);
    }
}
