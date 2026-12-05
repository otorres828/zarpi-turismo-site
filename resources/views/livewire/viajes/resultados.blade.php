{{--
    RESULTADOS — Rodando
    Presenta tramos programados y conserva los filtros en el querystring.

    Componentes utilizados:
    - <x-results.filters />: Filtros de horario, servicio y precio.
    - <x-results.transport-tabs />: Tipos de transporte.
    - <x-results.dates />: Selector de días.
    - <x-results.sort />: Orden y cantidad de resultados.
    - <x-results.trips />: Listado de salidas.
    - <x-results.mobile-filters />: Filtros para móvil.
    - <x-results.skeleton />: Tarjetas de carga inicial y al cambiar la fecha.
--}}

@section('title', 'Resultados de viajes')

<main
    wire:init="cargarResultados"
    x-data="resultadosViajes"
    x-on:popstate.window="leerUrl()"
    x-effect="$dispatch('results-date-changed', {date: fecha})"
    class="results-page home-container bg-slate-50 pb-12 pt-5 font-display text-[#091C3B] dark:bg-background-dark dark:text-white lg:pt-6"
>

    <nav class="mb-2 hidden items-center gap-2 text-xs text-gray-500 dark:text-gray-400 lg:flex" aria-label="breadcrumbs">
        <a class="hover:text-primary" href="{{ route('home') }}" wire:navigate>Inicio</a>
        <span class="material-symbols-outlined text-xs" aria-hidden="true">chevron_right</span>
        <span class="font-medium">{{ trim(str_ireplace('Terminal de Pasajeros de', '', $origen)) }} a {{ trim(str_ireplace('Terminal de Pasajeros de', '', $destino)) }}</span>
    </nav>

    @error('resultados')
        <p role="alert" class="mb-4 rounded-xl border border-red-200 bg-white p-4 text-sm text-red-600">{{ $message }}</p>
        <button type="button" x-on:click="cargarViajes()" x-bind:disabled="cargando" class="mb-4 rounded-xl bg-white px-4 py-2 text-sm font-bold text-[#0091FF]">Reintentar</button>
    @enderror

    <div x-cloak class="flex flex-col gap-6 lg:flex-row">

        <aside class="hidden w-80 shrink-0 lg:block">
            <div class="sticky top-28 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-sm">

                <x-results.filters filter-id="desktop" />

            </div>
        </aside>

        <div class="min-w-0 flex-1 space-y-3">

            <x-results.transport-tabs />

            <x-results.dates />

            <div x-show="cargando" role="status" aria-live="polite">

                <x-results.skeleton />

            </div>

            <div x-show="!cargando && !$wire.errorResultados" class="space-y-3">

                <x-results.sort />

                <x-results.trips :trips="$trips" />

                <p class="text-xs text-slate-500">La tarifa mostrada corresponde al pasaje. Los cupos y el total se validan al reservar.</p>

            </div>

        </div>

    </div>

    <x-results.mobile-filters />

    <livewire:viajes.detalle-modal />


</main>

@include('components.results.script')
