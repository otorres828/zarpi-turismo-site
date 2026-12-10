<?php

namespace App\View\Composers;

use App\Support\TiendaAgencia;
use Illuminate\View\View;

class HomeLayoutComposer
{
    public function compose(View $view): void
    {
        // El middleware ya resolvió el dominio; aquí solo leemos su contexto, sin consultar la base.
        $agenciaDominio = TiendaAgencia::datos();
        $agenciaFooter = $view->getData()['agenciaFooter'] ?? null;

        // HomeAgencia aporta su agencia también cuando se visita desde el dominio de Zarpi.
        if (empty($agenciaFooter)) {
            $agenciaFooter = $agenciaDominio;
        }

        $view->with([
            'agenciaDominio' => $agenciaDominio,
            'agenciaFooter' => $agenciaFooter,
        ]);
    }
}
