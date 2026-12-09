<?php

namespace App\Livewire\Concerns;

use App\Support\TiendaAgencia;
use Livewire\Attributes\Locked;

trait ConTienda
{
    #[Locked]
    public ?int $tiendaOrigenId = null;

    public function mountConTienda(): void
    {
        $this->tiendaOrigenId = TiendaAgencia::id();
    }

    public function hydrateConTienda(): void
    {
        abort_unless($this->tiendaOrigenId === TiendaAgencia::id(), 404);
    }
}
