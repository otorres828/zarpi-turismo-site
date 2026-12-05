@props(['detalle'])

<section x-data="mapaViaje" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" aria-label="Mapa del viaje">

    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-6 py-4">

        <h2 class="flex items-center gap-2 text-base font-bold">
            <span class="material-symbols-outlined text-[#0091FF]" aria-hidden="true">map</span>
            Ruta
        </h2>

        <span class="text-xs text-slate-500">La línea conecta los terminales como referencia; no representa el recorrido por carretera</span>

    </div>

    <div wire:ignore class="relative isolate h-72 bg-slate-100 sm:h-80">

        <div
            data-route-map
            data-origin-coordinates="{{ json_encode($detalle['coordenadas_origen']) }}"
            data-destination-coordinates="{{ json_encode($detalle['coordenadas_destino']) }}"
            data-origin-name="{{ $detalle['terminal_origen'] }}"
            data-destination-name="{{ $detalle['terminal_destino'] }}"
            class="absolute inset-0"
            role="region"
            aria-label="Mapa de los terminales de origen y destino"
        ></div>

        <div data-map-unavailable hidden class="absolute inset-0">

            <p class="flex h-full items-center justify-center p-6 text-center text-sm text-slate-500">No hay coordenadas válidas para mostrar ambos terminales.</p>

        </div>

    </div>

</section>
