{{-- TARJETA DE PAQUETE — Enlace a la oferta concreta dentro de una salida. --}}
@props(['programacion'])
@php
    $url = route('agencias.programaciones.show', [
        'agencia_id' => $programacion['agencia_id'],
        'programacion_id' => $programacion['slug'] ?? $programacion['id'],
        'opcion' => $programacion['paquete_id'],
    ]);
@endphp

<a href="{{ $url }}" class="offer-card" wire:navigate>
    <div class="offer-card-photo">
        <img src="{{ $programacion['imagen_url'] }}" alt="" width="800" height="800" loading="lazy">
        <span>{{ $programacion['categoria_nombre'] }}</span>
    </div>
    <div class="offer-card-copy">
        <small>{{ $programacion['destino'] }} · {{ $programacion['agencia'] }}</small>
        <h3>{{ $programacion['nombre'] }}</h3>
        <p class="offer-option">
            {{ $programacion['nombre_paquete'] }} · {{ trans_choice('1 persona|:count personas', $programacion['personas']) }}
        </p>
        <p class="offer-date">{{ $programacion['fecha'] }} · {{ $programacion['duracion'] }}</p>
        <div class="offer-card-foot">
            <span><strong>USD {{ number_format($programacion['precio'], 2) }}</strong> por paquete</span>
            <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
        </div>
    </div>
</a>
