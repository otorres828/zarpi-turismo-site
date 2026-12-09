<?php

namespace App\Http\Middleware;

use App\Support\TiendaAgencia;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Comprueba desde qué sitio se envía una acción Livewire; no identifica a la agencia.
 * ResolveAgenciaDomain ya resolvió el dominio de destino en el middleware web.
 */
class VerifyLivewireOrigin
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        // En Zarpi usamos la lista de orígenes completos configurada en LIVEWIRE_ALLOWED_ORIGINS.
        $allowedOrigins = array_filter(array_map(
            'trim',
            explode(',', config('security.livewire_allowed_origins', ''))
        ));

        $origin = $request->header('Origin');
        $referer = $request->header('Referer');

        // Bloquear solicitudes cross-site identificadas
        // por el navegador.
        if ($request->header('Sec-Fetch-Site') === 'cross-site') {
            abort(403, 'Solicitud externa no autorizada.');
        }

        // Origin tiene prioridad sobre Referer.
        $source = $origin ?: $referer;

        if (! $source) {
            abort(403, 'Origen no identificado.');
        }

        $requestOrigin = $this->normalizeOrigin($source);

        $allowedOrigins = array_filter(array_map(
            fn ($url) => $this->normalizeOrigin($url),
            $allowedOrigins
        ));

        // Una tienda reconocida solo acepta acciones desde su propio origen (protocolo, host y puerto).
        // No hace falta añadir cada agencia a la lista del sitio general.
        if (TiendaAgencia::id() !== null) {
            $allowedOrigins = [$this->normalizeOrigin($request->getSchemeAndHttpHost())];
        }

        if (
            ! $requestOrigin ||
            ! in_array($requestOrigin, $allowedOrigins, true)
        ) {
            abort(403, 'Origen no autorizado.');
        }

        return $next($request);
    }

    // Compara orígenes equivalentes: ignora rutas y puertos predeterminados y rechaza URLs con credenciales.
    private function normalizeOrigin(string $url): ?string
    {
        $parts = parse_url($url);

        if (
            $parts === false ||
            ! isset($parts['scheme'], $parts['host']) ||
            isset($parts['user']) ||
            isset($parts['pass'])
        ) {
            return null;
        }

        $scheme = strtolower($parts['scheme']);
        $host = strtolower(rtrim($parts['host'], '.'));

        if (! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        $port = $parts['port'] ?? null;
        $defaultPort = $scheme === 'https' ? 443 : 80;

        $portSuffix = $port && $port !== $defaultPort
            ? ':'.$port
            : '';

        return "{$scheme}://{$host}{$portSuffix}";
    }
}
