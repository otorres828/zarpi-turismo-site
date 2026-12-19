<section aria-label="Tipo de transporte">

    <div class="grid grid-cols-3 overflow-hidden rounded-2xl border border-slate-200/70 bg-white dark:border-slate-700">

        <template x-for="option in opcionesTransporte" :key="option.mode">

            <label
                :title="option.count + (option.count === 1 ? ' opción disponible' : ' opciones disponibles')"
                class="flex h-14 min-w-0 flex-col items-center justify-center gap-1 border-b-[3px] px-1 text-center transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-3px] focus-visible:outline-[#0091FF] sm:gap-1.5 sm:px-3"
                :class="transporte === option.mode ? 'border-[#0091FF] text-[#0091FF]' :
                    'border-transparent text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-white/5'">

                <input type="radio" name="filtro-transporte" x-model="transporte" :value="option.mode" :aria-label="option.label" class="sr-only">

                <span class="flex flex-col items-center justify-center gap-0.5 sm:flex-row sm:gap-2"><span
                        class="material-symbols-outlined text-xl" aria-hidden="true"
                        x-text="option.icon"></span><span
                        class="whitespace-nowrap text-[11px] font-bold sm:text-sm"
                        x-text="option.label"></span></span>
            </label>

        </template>

    </div>

</section>
