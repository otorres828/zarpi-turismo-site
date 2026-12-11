<?php

use App\Http\Middleware\ResolveAgenciaDomain;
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
        // Resuelve la agencia en cada petición web, incluido el endpoint de actualización de Livewire.
        $middleware->web(append: [ResolveAgenciaDomain::class]);
        // La tienda suspendida muestra mantenimiento también en páginas que exigen iniciar sesión.
        $middleware->prependToPriorityList(
            AuthenticatesRequests::class,
            ResolveAgenciaDomain::class,
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
