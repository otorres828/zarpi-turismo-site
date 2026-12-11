<?php

namespace App\Http\Middleware;

use App\Models\Agencia;
use App\Support\ImagenCatalogo;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Identifica la tienda por el dominio recibido, sin cambiar la URL del navegador.
 * Se ejecuta en el grupo web: páginas y solicitudes de actualización de Livewire.
 */
class ResolveAgenciaDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        // $host contiene solo el dominio, sin protocolo, puerto ni ruta; normalizamos su escritura.
        $host = strtolower(rtrim($request->getHost(), '.'));
        // El contexto pertenece a esta petición; nunca debe conservar la agencia de otra petición.
        $request->attributes->remove('tienda_agencia');

        // APP_URL y PLATFORM_HOSTS identifican Zarpi general: sin agencia, id() devuelve null.
        if (in_array($host, config('tiendas.platform_hosts'), true)) {
            return $next($request);
        }

        // Los dominios de tiendas se registran en agencias.dominio, no en PLATFORM_HOSTS.
        // Primero identificamos el dominio, incluso si la agencia está temporalmente desactivada.
        $agencia = Agencia::searchHost($host);

        abort_unless($agencia, 404);

        // Un dominio conocido suspendido muestra mantenimiento; nunca continúa al catálogo general.
        // No publicamos si la suspensión corresponde al estado o a cobranza.
        if ($agencia->estatus !== 1 || $agencia->bloqueada_por_cobranza_at !== null) {
            return response()->view('agencias.mantenimiento', [
                'nombre' => $agencia->nombre,
                'logo' => ImagenCatalogo::url('logos', $agencia->id, $agencia->logo_header ?: $agencia->logo),
            ], 503, ['Retry-After' => '300', 'Cache-Control' => 'no-store, private']);
        }

        // 'tienda_agencia' es un atributo interno del servidor; no es un parámetro del navegador.
        // TiendaAgencia::datos() e id() lo leen sin volver a consultar la base de datos.
        $logo = ImagenCatalogo::url('logos', $agencia->id, $agencia->logo);
        $request->attributes->set('tienda_agencia', [
            'id' => (int) $agencia->id,
            'nombre' => $agencia->nombre,
            'logo_url' => $logo,
            'logo_header_url' => ImagenCatalogo::url('logos', $agencia->id, $agencia->logo_header) ?? $logo,
            'logo_footer_url' => ImagenCatalogo::url('logos', $agencia->id, $agencia->logo_footer) ?? $logo,
            'favicon_url' => ImagenCatalogo::url('logos', $agencia->id, $agencia->favicon),
            'telefono_publico' => $agencia->telefono_publico,
            'colores_sidebar' => $agencia->colores_sidebar,
        ]);

        return $next($request);
    }
}
