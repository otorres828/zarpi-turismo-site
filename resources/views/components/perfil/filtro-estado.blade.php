{{-- Filtros del historial del viajero. Cada botón muestra las reservas de un estado. --}}
@props(['estados', 'activo'])

<div class="reservas-filtro" role="group" aria-label="Filtrar reservas por estado">

    @foreach (['' => 'Todas'] + $estados as $codigo => $etiqueta)

        <button type="button" wire:click="$set('estado', '{{ $codigo }}')" aria-pressed="{{ (string) $codigo === $activo ? 'true' : 'false' }}">
            {{ $etiqueta }}
        </button>

    @endforeach

</div>
