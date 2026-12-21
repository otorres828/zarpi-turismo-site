<?php

use App\Http\Middleware\CheckBlockedIps;
use App\Http\Middleware\RedirectPhpRequests;
use App\Http\Middleware\ResolveAgenciaDomain;
use App\Support\LivewireIpBlocker;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // Redirige las solicitudes a rutas .php al inicio del mismo dominio.
        $middleware->prepend(RedirectPhpRequests::class);

        // Rechaza las IP registradas en la lista de bloqueos del sitio.
        $middleware->web(prepend: [
            CheckBlockedIps::class,
        ]);

        // Rechazar IPs bloqueadas antes de abrir sesiones, validar CSRF o aplicar throttle.
        $middleware->prependToPriorityList(
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            CheckBlockedIps::class,
        );

        // Resuelve la agencia en cada petición web, incluido el endpoint de actualización de Livewire.
        $middleware->web(append: [ResolveAgenciaDomain::class]);
        
        // La tienda suspendida muestra mantenimiento también en páginas que exigen iniciar sesión.
        $middleware->prependToPriorityList(
            AuthenticatesRequests::class,
            ResolveAgenciaDomain::class,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->report(function (Throwable $e) {

            $request = request();
            $ipBlocker = app(LivewireIpBlocker::class);

            // Guardar el bloqueo antes de continuar con el registro y el correo de errores.
            if ($ipBlocker->shouldBlock($e, $request)) {
                $ipBlocker->block($e, $request);
            }
        });

        // La petición que activó el bloqueo recibe 403; las siguientes se rechazan por middleware.
        $exceptions->render(function (Throwable $e, Request $request) {
            if (app(LivewireIpBlocker::class)->shouldBlock($e, $request)) {
                return response()->json(['message' => 'IP bloqueada permanentemente.'], 403);
            }
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
