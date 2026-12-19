<div
    class="flex flex-col gap-3 rounded-xl bg-white p-2 text-gray-700 shadow-sm dark:bg-background-dark dark:text-gray-200 sm:flex-row sm:items-center sm:justify-between">

    <div class="flex flex-wrap items-center gap-2">

        <button type="button" x-on:click="showFilters = true"
            class="rounded-lg border bg-gray-50 px-5 py-2.5 text-sm font-bold dark:bg-gray-800 lg:hidden">Filtros</button>

        <label class="min-w-[150px] flex-1 md:hidden"><span class="sr-only">Ordenar viajes</span><select
                x-model="sort"
                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm dark:border-gray-700 dark:bg-background-dark">
                <option value="barato">Más Barato</option>
                <option value="rapido">Más Rápido</option>
                <option value="temprano">Más Temprano</option>
            </select></label>

        <div class="hidden flex-wrap items-center gap-1 md:flex">

            @foreach (['barato' => 'Más Barato', 'rapido' => 'Más Rápido', 'temprano' => 'Más Temprano'] as $key => $label)

                <button type="button" x-on:click="sort = '{{ $key }}'"
                    :aria-pressed="sort === '{{ $key }}'"
                    class="rounded-lg px-3 py-2.5 text-sm font-semibold"
                    :class="sort === '{{ $key }}' ? 'bg-[#0091FF]/10 text-[#0091FF]' :
                        'text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-800'">{{ $label }}</button>

            @endforeach

        </div>

    </div>

    <p class="px-4 text-sm text-gray-500 dark:text-gray-400" aria-live="polite"
        x-text="viajesVisibles.length + (viajesVisibles.length === 1 ? ' viaje encontrado' : ' viajes encontrados')">
    </p>

</div>
