<?php

namespace App\Http\Middleware;

use App\Support\ImagenCatalogo;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ResolveAgenciaDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = strtolower(rtrim($request->getHost(), '.'));
        $request->attributes->remove('tienda_agencia');

        if (in_array($host, config('tiendas.platform_hosts'), true)) {
            return $next($request);
        }

        $agencia = DB::table('agencias')->where('dominio', $host)
            ->where('estatus', 1)->whereNull('bloqueada_por_cobranza_at')
            ->first(['id', 'nombre', 'logo', 'telefono_publico']);
        abort_unless($agencia, 404);

        $request->attributes->set('tienda_agencia', [
            'id' => (int) $agencia->id,
            'nombre' => $agencia->nombre,
            'logo_url' => ImagenCatalogo::url('logos', $agencia->id, $agencia->logo),
            'telefono_publico' => $agencia->telefono_publico,
        ]);

        return $next($request);
    }
}
