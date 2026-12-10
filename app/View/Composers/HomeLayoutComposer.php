<?php

namespace App\View\Composers;

use App\Support\TiendaAgencia;
use Illuminate\View\View;

class HomeLayoutComposer
{
    public function compose(View $view): void
    {
        // Cabecera y footer dependen únicamente del dominio resuelto por el middleware.
        // En Zarpi es null, incluso al visitar /agencias/{agencia_slug}.
        $view->with('agenciaDominio', TiendaAgencia::datos());
    }
}
