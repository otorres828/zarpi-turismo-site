<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;

class RedirectFrontControllerUrl
{
    public function handle(Request $request, Closure $next)
    {
        if (! in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        if (preg_match('~^/index\.php(?:/+([^?\\\\]*))?(\?.*)?$~D', $request->getRequestUri(), $parts)) {
            return new RedirectResponse('/'.($parts[1] ?? '').($parts[2] ?? ''), 301);
        }

        return $next($request);
    }
}
