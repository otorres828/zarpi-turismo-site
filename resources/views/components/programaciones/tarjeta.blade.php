{{-- TARJETA DE SALIDA — Precio y enlace al paquete que coincide con la búsqueda. --}}
@props(['programacion'])
@php($url = route('programaciones.show', ['slug' => $programacion['slug'], 'paquete' => $programacion['paquete_inicial']]))

<article class="home-experience">
    <a class="home-experience-cover" href="{{ $url }}" wire:navigate aria-label="Ver {{ $programacion['nombre'] }}">
        <img src="{{ asset($programacion['imagen']) }}" alt="{{ $programacion['destino'] }}" width="800" height="600" loading="lazy">
        <span class="home-experience-category">{{ $programacion['categoria_nombre'] }}</span>
        <span class="home-experience-duration">{{ $programacion['duracion_catalogo'] }}</span>
    </a>
    <div class="home-experience-body">
        <p class="home-experience-location"><span class="material-symbols-outlined" aria-hidden="true">location_on</span>{{ $programacion['destino'] }}</p>
        <h3><a href="{{ $url }}" wire:navigate>{{ $programacion['nombre'] }}</a></h3>
        <p class="home-experience-date"><span class="material-symbols-outlined" aria-hidden="true">calendar_month</span>{{ $programacion['fecha'] }}</p>
        <p class="home-experience-agency">{{ $programacion['agencia'] }} · {{ trans_choice('1 paquete|:count paquetes', count($programacion['paquetes'])) }}</p>
        <div class="home-experience-price">
            <p><span>Desde</span> <strong>USD {{ number_format($programacion['precio'], 2) }}</strong><small>por paquete · {{ $programacion['personas'] }} {{ $programacion['personas'] === 1 ? 'persona' : 'personas' }}</small></p>
            <a href="{{ $url }}" wire:navigate aria-label="Ver {{ $programacion['nombre'] }}">↗</a>
        </div>
    </div>
</article>
