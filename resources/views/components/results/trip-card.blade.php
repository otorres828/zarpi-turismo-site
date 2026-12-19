@props(['trip'])

<article
    x-on:click="if (!$event.target.closest('a, button')) $dispatch('ver-detalle-viaje', {viaje: trips.find(viaje => viaje.id === {{ $trip['id'] }})})"
    x-on:keydown.enter.stop="if ($event.target === $el) { $event.preventDefault(); $dispatch('ver-detalle-viaje', {viaje: trips.find(viaje => viaje.id === {{ $trip['id'] }})}) }"
    x-on:keydown.space.stop="if ($event.target === $el) { $event.preventDefault(); $dispatch('ver-detalle-viaje', {viaje: trips.find(viaje => viaje.id === {{ $trip['id'] }})}) }"
    tabindex="0"
    style="cursor: pointer;"
    aria-label="Ver detalles del viaje de {{ $trip['empresa'] }}, de {{ $trip['origen'] }} a {{ $trip['destino'] }}"
    class="group relative overflow-hidden rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm transition-all duration-300 hover:border-[#0091FF]/20 hover:shadow-lg hover:shadow-slate-200/40 dark:bg-background-dark dark:border-gray-800 dark:hover:shadow-none {{ $trip['agotado'] ? 'opacity-70' : '' }}"
    itemscope
    itemtype="{{ $trip['tipo_transporte'] === 'autobus' ? 'https://schema.org/BusTrip' : 'https://schema.org/Trip' }}">

    {{-- Barra lateral animada en hover --}}

    <div
        class="absolute top-0 left-0 h-full w-1 bg-[#0091FF] transform -translate-x-full transition-transform group-hover:translate-x-0">
    </div>

    <div class="flex flex-row flex-wrap items-center gap-4 lg:gap-8">

        {{-- Logo e Información del Operador --}}

        <div class="flex w-auto items-center gap-4">

            <div
                class="flex size-16 shrink-0 items-center justify-center rounded-lg bg-gray-50 p-2 dark:bg-gray-800 dark:border dark:border-gray-700">

                @if ($trip['logo'])

                    <img src="{{ $trip['logo'] }}" alt="{{ $trip['empresa'] }}"
                        class="w-full object-contain grayscale transition-all group-hover:grayscale-0"
                        width="64" height="64" loading="lazy" decoding="async">

                @endif

                @if (!$trip['logo'])

                    <span class="material-symbols-outlined text-3xl text-[#0091FF]"
                        aria-hidden="true"> {{ $trip['icono_transporte'] }}</span>

                @endif

            </div>

            <div>

                <h4 class="font-display text-sm font-extrabold tracking-tight">{{ $trip['empresa'] }}</h4>
                <p class="text-xs font-medium text-gray-400 dark:text-gray-500">{{ $trip['servicio'] }}</p>
                <span x-show="@js($trip['tipo_transporte'] === 'carro')"
                    class="mt-1 inline-block rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] text-slate-600 dark:bg-slate-800 dark:text-slate-300"
                    >{{ $trip['tipo_salida'] === 'when_full' ? 'Sale al completar puestos' : 'Salida fija' }}</span>

            </div>

        </div>

        {{-- Tiempos, Duración y Línea de Trayecto (Responsive móvil/escritorio) --}}

        <div class="flex-1 min-w-[220px] w-full flex flex-col gap-4">

            {{-- Versión Móvil: Horarios arriba --}}

            <div class="flex items-start justify-between gap-4 sm:hidden">

                <div class="text-left">

                    <div class="font-display text-2xl font-extrabold leading-none whitespace-nowrap">{{ $trip['hora_salida'] }}</div>

                    <div class="mt-1 text-xs font-medium leading-relaxed text-slate-500">{{ $trip['origen'] }}</div>

                </div>

                <div class="text-right">

                    <div class="font-display text-2xl font-extrabold leading-none whitespace-nowrap">{{ $trip['hora_llegada'] }}</div>

                    <div class="mt-1 text-xs font-medium leading-relaxed text-slate-500 dark:text-gray-400">{{ $trip['destino'] }}</div>

                </div>

            </div>

            {{-- Versión Escritorio: Horarios con línea central --}}

            <div
                class="hidden sm:flex flex-1 flex-row sm:items-center justify-between gap-4">

                <div class="text-left">

                    <div class="font-display text-2xl font-extrabold leading-none whitespace-nowrap">{{ $trip['hora_salida'] }}</div>

                    <div class="mt-1 text-xs font-medium leading-relaxed text-slate-500">{{ $trip['origen'] }}</div>

                </div>

                <div class="flex-1 min-w-0 px-4 flex flex-col items-center">

                    <div class="mb-2 text-[10px] font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500">{{ $trip['duracion'] }}</div>

                    <div
                        class="relative w-full h-px bg-gray-200 dark:bg-gray-700 flex items-center justify-center">

                        <div
                            class="absolute left-0 size-2 rounded-full bg-gray-300 dark:bg-gray-600">
                        </div>

                        <div class="absolute right-0 size-2 rounded-full bg-[#0091FF]">
                        </div>

                        <span
                            class="material-symbols-outlined bg-white dark:bg-background-dark px-1 text-base text-[#0091FF]">chevron_right</span>

                    </div>

                    <div class="mt-3 flex flex-wrap justify-center gap-3">

                        @foreach ($trip['amenidades'] as $amenity)

                            <span
                                class="material-symbols-outlined text-lg text-slate-400 transition-colors cursor-help hover:text-[#0091FF]"
                                title="{{ $amenity }}">{{ $amenity }}</span>

                        @endforeach

                    </div>

                </div>

                <div class="text-right">

                    <div class="font-display text-2xl font-extrabold leading-none whitespace-nowrap">{{ $trip['hora_llegada'] }}</div>

                    <div class="mt-1 text-xs font-medium leading-relaxed text-slate-500 dark:text-gray-400">{{ $trip['destino'] }}</div>

                </div>

            </div>

            {{-- Línea de Trayecto para Móvil --}}

            <div class="sm:hidden flex-1 px-1 flex flex-col items-center">

                <div class="mb-2 text-[10px] font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500">{{ $trip['duracion'] }}</div>

                <div
                    class="relative w-full h-px bg-gray-200 dark:bg-gray-700 flex items-center justify-center">

                    <div
                        class="absolute left-0 size-2 rounded-full bg-gray-300 dark:bg-gray-600">
                    </div>

                    <div class="absolute right-0 size-2 rounded-full bg-[#0091FF]"></div>

                    <span
                        class="material-symbols-outlined bg-white dark:bg-background-dark px-1 text-base text-[#0091FF]">chevron_right</span>

                </div>

                <div class="mt-3 flex flex-wrap justify-center gap-3">

                    @foreach ($trip['amenidades'] as $amenity)

                        <span
                            class="material-symbols-outlined text-lg text-slate-400 transition-colors cursor-help hover:text-[#0091FF]"
                            title="{{ $amenity }}">{{ $amenity }}</span>

                    @endforeach

                </div>

            </div>

        </div>

        {{-- Precios y Botón de Acción --}}

        <div
            class="w-full sm:w-auto flex flex-col items-center sm:items-end gap-3 sm:gap-4 sm:ml-auto sm:border-l sm:border-gray-100 dark:sm:border-gray-800 sm:pl-4 lg:w-48 lg:flex-col lg:justify-center lg:pl-8">

            @if (!$trip['agotado'])

                <div class="text-center sm:text-right w-full">

                    <div class="flex items-center gap-1 justify-center sm:justify-end">

                        <span class="text-xs font-bold text-gray-400">$</span>
                        <span
                            class="font-display text-3xl font-extrabold text-[#091C3B] dark:text-white">{{ $trip['cotizar']['precios']['monto_total']['usd'] }}</span>
                        <span class="text-xs font-bold text-gray-400">USD</span>

                    </div>

                    <div x-show="@js((bool) $trip['cotizar']['precios']['monto_total']['bs'])"
                        class="text-[11px] font-bold text-gray-400 dark:text-gray-500"
                        >≈ {{ $trip['cotizar']['precios']['monto_total']['bs'] }} Bs</div>

                    <div x-show="@js($trip['asientos_disponibles'] > 0)"
                        class="mt-1 text-[11px] font-bold text-[#0091FF]"
                        >Solo {{ $trip['asientos_disponibles'] }} {{ $trip['tipo_transporte'] === 'carro' ? 'puestos' : 'asientos' }}

                    </div>

                    <button type="button" x-on:click.stop="$dispatch('seleccionar-viaje', {id: {{ $trip['id'] }}})"
                        aria-label="Seleccionar viaje {{ $trip['empresa'] }}"
                        class="mt-3 w-full sm:w-auto max-w-[240px] mx-auto sm:mx-0 boton-naranja text-white font-bold py-3 px-6 rounded-xl transition-all shadow-md group-hover:shadow-[#FF6F00]/30 text-center block">Seleccionar</button>

                </div>

            @endif

            @if ($trip['agotado'])

                <div class="text-center sm:text-right w-full py-4">

                    <p class="text-xl font-bold uppercase text-slate-400">Agotado</p>

                </div>

            @endif

        </div>

    </div>

    {{-- Información adicional específica para Carro / Puesto --}}

    <div x-show="@js($trip['tipo_transporte'] === 'carro' && (bool) $trip['equipaje'])"
        class="mt-4 grid gap-2 border-t border-slate-100 pt-4 text-xs text-slate-500 dark:border-slate-700 dark:text-slate-400 sm:grid-cols-2">

        <p x-show="@js((bool) $trip['equipaje'])" class="flex items-start gap-2">
            <span class="material-symbols-outlined text-base text-[#0091FF]"
                aria-hidden="true">location_on</span>
            <span >Punto de encuentro: {{ $trip['origen'] }}</span>
        </p>
        <p class="flex items-start gap-2">
            <span class="material-symbols-outlined text-base text-[#0091FF]"
                aria-hidden="true">luggage</span>
            <span > {{ $trip['equipaje'] }}</span>
        </p>

    </div>

</article>
