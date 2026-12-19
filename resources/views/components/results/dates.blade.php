<div class="results-dates-scroll flex items-center gap-2 overflow-x-auto rounded-2xl border border-gray-100 bg-white p-2 dark:border-gray-800 dark:bg-background-dark"
    aria-label="Fecha del viaje">

    <button type="button" x-on:click="cambiarDia(-1)" :disabled="!fechaValida(fecha) || fecha <= today"
        aria-label="Día anterior"
        class="flex size-10 shrink-0 items-center justify-center rounded-xl border hover:bg-[#0091FF]/10 disabled:opacity-40"><span
            class="material-symbols-outlined" aria-hidden="true">chevron_left</span></button>

    <div class="flex min-w-max flex-1 items-center justify-center gap-2">

        <template x-for="day in fechasVisibles" :key="day">

            <button type="button" x-on:click="seleccionarFecha(day)" :disabled="day < today"
                :aria-pressed="day === fecha"
                class="min-w-[100px] rounded-xl border px-4 py-3 text-center transition disabled:cursor-not-allowed disabled:opacity-40 sm:min-w-[160px]"
                :class="day === fecha ? 'border-[#0091FF] bg-[#0091FF] text-white' :
                    'border-gray-100 bg-gray-50 text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200'">
                <strong class="text-sm md:hidden" x-text="etiquetaFecha(day, true)"></strong><strong
                    class="hidden text-sm md:block" x-text="etiquetaFecha(day)"></strong>
            </button>

        </template>

    </div>

    <button type="button" x-on:click="cambiarDia(1)" aria-label="Día siguiente"
        class="flex size-10 shrink-0 items-center justify-center rounded-xl border hover:bg-[#0091FF]/10"><span
            class="material-symbols-outlined" aria-hidden="true">chevron_right</span></button>

</div>
