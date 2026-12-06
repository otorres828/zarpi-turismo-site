{{-- OPCIONES DE FILTRO — Casillas para la selección local móvil o el filtrado inmediato de escritorio. --}}
@props(['opciones', 'modelo', 'movil'])

@foreach ($opciones as $opcion)
    <label>
        <input
            type="checkbox"
            value="{{ $opcion['id'] }}"
            @if ($movil)
                x-model="borrador.{{ $modelo }}"
            @else
                wire:model="{{ $modelo }}"
                x-on:click="$nextTick(() => $wire.$refresh())"
            @endif
        >
        <span>{{ $opcion['nombre'] }}</span>
    </label>
@endforeach
