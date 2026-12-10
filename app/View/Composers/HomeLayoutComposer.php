<?php

namespace App\View\Composers;

use App\Support\TiendaAgencia;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeLayoutComposer
{
    public function compose(View $view): void
    {
        // El middleware ya resolvió la agencia del dominio actual.
        $agenciaDominio = TiendaAgencia::datos();
        $agenciaFooter = $agenciaDominio;

        // Desde Zarpi, la ruta por slug necesita el contacto de la agencia visitada.
        // Consultamos solo sus datos públicos, sin cargar otra vez el catálogo completo.
        if ($agenciaFooter === null && request()->routeIs('agencias.show')) {
            $agencia = DB::table('agencias')
                ->where('slug', request()->route('agencia_slug'))
                ->where('estatus', 1)
                ->whereNull('bloqueada_por_cobranza_at')
                ->first(['id', 'nombre', 'telefono_publico']);

            $agenciaFooter = $agencia ? (array) $agencia : null;
        }

        $view->with([
            'agenciaDominio' => $agenciaDominio,
            'agenciaFooter' => $agenciaFooter,
        ]);
    }
}
