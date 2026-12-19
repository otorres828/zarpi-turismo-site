<?php

namespace App\Support;

use App\Models\TabIps;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Livewire\Exceptions\MethodNotFoundException;
use Livewire\Exceptions\PublicPropertyNotFoundException;
use Livewire\Features\SupportFileUploads\MissingFileUploadsTraitException;
use Livewire\Features\SupportLifecycleHooks\DirectlyCallingLifecycleHooksNotAllowedException;
use Throwable;

class LivewireIpBlocker
{
    /**
     * Limita el bloqueo a operaciones no permitidas en el endpoint de actualización
     * de Livewire. Los errores de validación, CSRF y otros fallos no activan esta regla.
     */
    public function shouldBlock(Throwable $exception, Request $request): bool
    {
        return $request->isMethod('POST')
            && $request->route()?->named('*livewire.update')
            // Cargas sin soporte, propiedades o métodos inexistentes y hooks llamados directamente.
            && ($exception instanceof MissingFileUploadsTraitException
                || $exception instanceof PublicPropertyNotFoundException
                || $exception instanceof MethodNotFoundException
                || $exception instanceof DirectlyCallingLifecycleHooksNotAllowedException);
    }

    public function block(Throwable $exception, Request $request): void
    {
        // Usar la IP resuelta por Laravel, sin leer encabezados de proxy directamente.
        $ip = $request->ip();

        if (!$ip || !filter_var($ip, FILTER_VALIDATE_IP)) {
            return;
        }

        // CheckBlockedIps consultará esta lista para rechazar las siguientes peticiones web.
        TabIps::blockIp($ip);

        // Registrar solo metadatos seleccionados; nunca cookies, tokens o valores del payload.
        Log::channel('ipblock')->warning('IP bloqueada por petición Livewire no permitida.', [
            'ip' => $ip,
            'url' => $request->url(),
            'exception' => $exception::class,
            'reason' => LivewireSecurityContext::clean($exception->getMessage()),
        ] + (new LivewireSecurityContext)->forRequest($request));

    }
}
