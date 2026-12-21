<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

class RedirectPhpRequests
{
    public function handle(Request $request, Closure $next): Response
    {
        // La URI original incluye index.php aunque el servidor lo use como punto de entrada.
        $ruta = rawurldecode(explode('?', $request->getRequestUri(), 2)[0]);

        if (preg_match('~\.php(?:/|$)~iD', $ruta)) {
            return new RedirectResponse('/', Response::HTTP_SEE_OTHER);
        }

        return $next($request);
    }
}
