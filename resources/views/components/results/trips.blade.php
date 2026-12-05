@props(['trips'])

<section aria-label="Resultados de viajes">

    <div x-show="viajesVisibles.length === 0"
        class="rounded-xl border border-gray-100 bg-white p-8 text-center shadow-sm dark:border-gray-800 dark:bg-background-dark">

        <span class="material-symbols-outlined mb-4 text-3xl text-[#0091FF]" aria-hidden="true">
            search_off
        </span>

        <h2 class="mb-2 text-lg font-bold">
            No hay resultados para esta búsqueda
        </h2>

        <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
            Ajusta la fecha, el precio o los filtros para ver más opciones.
        </p>

        <button x-show="transporte !== 'todos'" 
                type="button" 
                x-on:click="seleccionarTransporte('todos')"
                class="rounded-lg bg-[#0091FF]/10 px-4 py-3 text-sm font-bold text-[#0091FF]">
                Ver todos los transportes
        </button>

    </div>

    <ul class="grid gap-4">

        @foreach ($trips as $trip)

            <li
                wire:key="resultado-{{ $trip['id'] }}-{{ $trip['fecha_salida'] }}"
                data-trip-id="{{ $trip['id'] }}"
                x-show="viajesVisibles.some(viaje => viaje.id === {{ $trip['id'] }})"
                x-bind:style="{ order: viajesVisibles.findIndex(viaje => viaje.id === {{ $trip['id'] }}) }"
            >

                <x-results.trip-card :trip="$trip" />

            </li>

        @endforeach

    </ul>
    
</section>
