<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\TabIps;
use Illuminate\Support\Facades\Log;

class CheckBlockedIps
{
    /**
     * Middleware simple que solo verifica si una IP está bloqueada permanentemente
     * Se ejecuta ANTES del rate limiting para bloquear inmediatamente IPs en la lista negra
     */
    public function handle(Request $request, Closure $next)
    {
        $ip = $request->ip();

        // Verificar si la IP está bloqueada permanentemente
        if (TabIps::isBlocked($ip)) {
            Log::channel('ipblock')->debug("Acceso bloqueado para IP: {$ip}");
            return response('IP bloqueada permanentemente', 403);
        }

        return $next($request);
    }
}

