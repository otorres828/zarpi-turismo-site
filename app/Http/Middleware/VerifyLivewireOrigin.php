<?php

namespace App\Http\Middleware;

use App\Support\TiendaAgencia;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyLivewireOrigin
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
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
