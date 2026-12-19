{{-- PESTAÑAS DE LA SALIDA — Cada paquete actualiza sus condiciones y el importe de la selección. --}}
@props(['paquetes', 'activo', 'cambio'])

<div class="departure-tabs" role="tablist" aria-label="Paquetes de esta salida"
    x-on:keydown.right.prevent="$event.target.nextElementSibling?.focus() || false"
    x-on:keydown.left.prevent="$event.target.previousElementSibling?.focus() || false"
    x-on:keydown.home.prevent="$el.firstElementChild.focus()"
    x-on:keydown.end.prevent="$el.lastElementChild.focus()">

    @foreach ($paquetes as $id => $paquete)

        <button type="button" role="tab" id="opcion-{{ $id }}" aria-controls="condiciones-paquete"
            aria-selected="{{ (string) $id === $activo ? 'true' : 'false' }}"
            wire:click="seleccionarPaquete('{{ $id }}')">
            <strong>{{ $paquete['nombre'] }}</strong>

            <x-programaciones.precio
                :usd="$paquete['precio']"
                :$cambio
            />

        </button>

    @endforeach

</div>
