{{-- INFO DE LA SALIDA — Categoría del paquete elegido, descripción, itinerario y fechas. --}}
@props(['programacion', 'paquete'])

@php
    $descripcion = $programacion['descripcion'] ?? null;
    $itinerario = $programacion['itinerario'] ?? null;
@endphp

<div class="package-heading">
    <div>
        <p class="departure-category">{{ $paquete['categoria_nombre'] }} · {{ $programacion['destino'] }}, Venezuela</p>
        <h2 id="package-title">Sobre esta salida</h2>
    </div>
    <x-programaciones.compartir-paquete :programacion="$programacion" :paquete="$paquete" />
</div>

@if (filled($descripcion) || filled($itinerario))
    <div class="program-overview">
        @if (filled($descripcion))
            <p>{{ $descripcion }}</p>
        @endif

        @if (filled($itinerario))
            <p class="program-itinerary">{{ $itinerario }}</p>
        @endif
    </div>
@endif

<dl class="package-facts program-dates">
    <div>
        <dt>Fecha de inicio</dt>
        <dd>{{ $programacion['salida_at'] }}</dd>
    </div>
    <div>
        <dt>Fecha de finalización</dt>
        <dd>{{ $programacion['fin_at'] }}</dd>
    </div>
</dl>
