{{-- Acceso a las reservas desde la navegación pública del sitio. --}}
@props(['icono' => false])

@php
    $autenticado = auth('web')->check();
    $ruta = $autenticado ? 'mis-reservas.index' : 'lookup';
    $rutaActiva = $autenticado ? 'mis-reservas.*' : 'lookup';
@endphp

<a href="{{ route($ruta) }}" wire:navigate @if (request()->routeIs($rutaActiva)) aria-current="page" @endif>

    @if ($icono)

        <span class="material-symbols-outlined" aria-hidden="true">confirmation_number</span>

    @endif

    <span>{{ $autenticado ? 'Mis reservas' : 'Mi reserva' }}</span>
</a>
