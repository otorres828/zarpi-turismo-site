<div class="space-y-8">

    <div>

        <div class="mb-4 flex items-center justify-between">

            <h2 class="text-lg font-bold">Filtros</h2><button type="button" x-on:click="resetFilters()" class="text-xs font-bold uppercase tracking-wider text-primary hover:underline">Reiniciar</button>

        </div>

        <p class="text-sm leading-relaxed text-gray-500 dark:text-gray-400">Refina tu búsqueda para el viaje perfecto por Venezuela.</p>

    </div>

    <div class="space-y-4">

        <h3 class="flex items-center gap-2 text-sm font-bold uppercase tracking-wide text-primary"><span class="material-symbols-outlined text-lg" aria-hidden="true">schedule</span>Horario de salida</h3>

        <div class="flex flex-wrap gap-2">

            @foreach(['manana' => ['Mañana', 'light_mode'], 'tarde' => ['Tarde', 'wb_twilight'], 'noche' => ['Noche', 'dark_mode']] as $key => [$label, $icon])

                <button type="button" x-on:click="toggleSlot('{{ $key }}')" :aria-pressed="slot === '{{ $key }}'" class="departure-slot flex h-10 items-center justify-center gap-2 rounded-xl border px-4 text-sm font-semibold transition-colors"><span class="material-symbols-outlined text-sm" aria-hidden="true" x-text="slot === '{{ $key }}' ? 'check_circle' : '{{ $icon }}'">{{ $icon }}</span>{{ $label }}</button>

            @endforeach

        </div>

    </div>

    <div x-show="transporte !== 'carro'" class="space-y-3">

        <h3 class="flex items-center gap-2 text-sm font-bold uppercase tracking-wide text-primary"><span class="material-symbols-outlined text-lg" aria-hidden="true">airline_seat_recline_extra</span>Servicio de autobús</h3>

        <div class="space-y-1 rounded-xl bg-gray-50 p-4 dark:bg-gray-800/50">

            @foreach(['1' => 'Ejecutivo', '2' => 'Buscama', '3' => 'Semi-cama'] as $value => $label)

                <label class="flex cursor-pointer items-center gap-3 py-2 text-sm font-medium"><input type="checkbox" value="{{ $value }}" x-model="types" class="size-5 rounded border-gray-300 accent-primary">{{ $label }}</label>

            @endforeach

        </div>

    </div>

    <div class="space-y-4">

        <h3 class="flex items-center gap-2 text-sm font-bold uppercase tracking-wide text-primary"><span class="material-symbols-outlined text-lg" aria-hidden="true">payments</span>Rango de precio (USD)</h3>

        <div class="grid grid-cols-2 gap-3">

            @foreach(['minUsd' => 'Mínimo', 'maxUsd' => 'Máximo'] as $field => $label)

                <div>

                    <label for="{{ $filterId }}-{{ $field }}" class="text-xs font-bold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ $label }}</label>

                    <div class="relative mt-1">

                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400">$</span><input id="{{ $filterId }}-{{ $field }}" type="number" min="0" step="0.01" x-model="{{ $field }}" class="w-full rounded-lg border bg-white py-2 pl-6 pr-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary/20 dark:border-gray-700 dark:bg-background-dark">

                    </div>

                </div>

            @endforeach

        </div>

        <p class="text-[11px] text-gray-500 dark:text-gray-400">Introduce un rango en USD.</p>

    </div>

    <div class="rounded-xl border border-primary/20 bg-primary/10 p-4">

        <p class="text-xs font-bold text-primary">Compara antes de reservar</p><p class="mt-1 text-xs leading-relaxed text-slate-500 dark:text-slate-400">Revisa los horarios, el punto de encuentro y las condiciones de cada viaje.</p>

    </div>

</div>
