<div x-cloak x-show="showFilters" x-trap.inert.noscroll="showFilters"
    x-on:keydown.escape.window="showFilters = false" x-on:click.self="showFilters = false" role="dialog"
    aria-modal="true" aria-label="Filtros de viajes"
    class="fixed inset-0 z-[60] flex bg-black/40 backdrop-blur-sm">

    <div class="ml-auto h-full w-full max-w-sm overflow-y-auto bg-white p-5 shadow-xl dark:bg-background-dark">

        <button type="button" x-on:click="showFilters = false" aria-label="Cerrar filtros"
            class="mb-4 ml-auto flex size-10 items-center justify-center rounded-full border"><span
                class="material-symbols-outlined" aria-hidden="true">close</span></button>

        <x-results.filters filter-id="mobile" />

        <button type="button" x-on:click="showFilters = false"
            class="mt-6 w-full rounded-xl bg-[#0091FF] px-4 py-3 font-bold text-white">Ver resultados</button>

    </div>

</div>
