<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LivewireSecurityContext
{
    public function forRequest(Request $request): array
    {
        $headers = [];
        foreach (['User-Agent', 'Sec-Fetch-Site', 'Sec-Fetch-Mode', 'Sec-Fetch-Dest', 'Content-Type', 'Accept', 'X-Livewire'] as $name) {
            $headers[strtolower($name)] = self::clean($request->header($name));
        }
        $headers['origin'] = $this->sourceUrl($request->header('Origin'), false);
        $headers['referer'] = $this->sourceUrl($request->header('Referer'), true);

        // No iniciar sesiones nuevas para registrar un evento.
        $session = $request->hasSession() ? $request->session() : null;
        $key = (string) config('app.key');
        $sessionHash = $session?->isStarted() && $key !== ''
            ? hash_hmac('sha256', 'livewire-security:'.$session->getId(), $key)
            : null;

        $components = $request->input('components');
        $components = is_array($components) ? $components : [];
        $summaries = [];
        // Límites propios para que el diagnóstico no multiplique el tamaño del log.
        foreach (array_slice($components, 0, 10) as $component) {
            if (! is_array($component)) {
                continue;
            }

            $snapshot = $component['snapshot'] ?? null;
            $snapshot = is_string($snapshot) && strlen($snapshot) <= 1024 * 1024
                ? json_decode($snapshot, true, 32)
                : null;
            $calls = is_array($component['calls'] ?? null) ? $component['calls'] : [];
            $updates = is_array($component['updates'] ?? null) ? $component['updates'] : [];
            $methods = [];
            foreach (array_slice($calls, 0, 20) as $call) {
                $methods[] = $this->identifier(is_array($call) ? ($call['method'] ?? null) : null);
            }

            $summaries[] = [
                // Es una etiqueta del cliente; no se usa para autorizar ni cargar componentes.
                'component' => $this->identifier($snapshot['memo']['name'] ?? null),
                'call_count' => count($calls),
                'methods' => $methods,
                'update_count' => count($updates),
                'properties' => array_map($this->identifier(...), array_slice(array_keys($updates), 0, 20)),
                'truncated' => count($calls) > 20 || count($updates) > 20,
            ];
        }

        return [
            'request_id' => (string) Str::uuid(),
            'http_method' => $request->method(),
            'status_code' => 403,
            'headers' => $headers,
            'payload_bytes' => strlen($request->getContent()),
            'session' => [
                'cookie_present' => $request->cookies->has((string) config('session.cookie')),
                'xsrf_cookie_present' => $request->cookies->has('XSRF-TOKEN'),
                'fingerprint' => $sessionHash,
            ],
            'livewire' => [
                'component_count' => count($components),
                'components' => $summaries,
                'truncated' => count($components) > 10,
            ],
        ];
    }

    public static function clean(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = mb_convert_encoding($value, 'UTF-8', 'UTF-8');

        return mb_substr(preg_replace('/[\x00-\x1F\x7F]/', ' ', $value), 0, 512);
    }

    private function identifier(mixed $value): ?string
    {
        // Conservar nombres técnicos, no cadenas arbitrarias enviadas como nombres.
        return is_string($value) && preg_match('/\A[A-Za-z_$][A-Za-z0-9_.$-]{0,159}\z/', $value)
            ? $value
            : null;
    }

    private function sourceUrl(?string $value, bool $includePath): ?string
    {
        if ($value === null) {
            return null;
        }
        if ($value === 'null') {
            return 'null';
        }

        $parts = parse_url($value);
        if ($parts === false || ! isset($parts['scheme'], $parts['host'])
            || ! in_array(strtolower($parts['scheme']), ['http', 'https'], true)) {
            return null;
        }

        // Excluir credenciales, query string y fragmentos incluso en encabezados falsificados.
        return self::clean(strtolower($parts['scheme']).'://'.$parts['host']
            .(isset($parts['port']) ? ':'.$parts['port'] : '')
            .($includePath ? ($parts['path'] ?? '') : ''));
    }
}
