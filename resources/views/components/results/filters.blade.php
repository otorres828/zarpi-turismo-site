@props(['filterId'])

<div class="space-y-5">

    <div>

        <div class="mb-2 flex items-center justify-between">

            <h2 class="text-base font-extrabold text-[#091C3B]">Filtros</h2>

            <button type="button" x-on:click="restablecerFiltros()" class="text-xs font-semibold text-[#0091FF] hover:underline">Restablecer</button>

        </div>

        <p class="text-xs leading-relaxed text-slate-500">Encuentra la salida que va contigo.</p>

    </div>

    <div class="space-y-3 border-t border-slate-100 pt-5">

        <h3 class="flex items-center gap-2 text-sm font-bold text-[#091C3B]">
            <span class="material-symbols-outlined text-lg text-[#0091FF]" aria-hidden="true">schedule</span>
            Horario de salida
        </h3>

        <div class="flex flex-wrap gap-2">

            @foreach (['manana' => ['Mañana', 'light_mode'], 'tarde' => ['Tarde', 'wb_twilight'], 'noche' => ['Noche', 'dark_mode']] as $key => [$label, $icon])

                <button
                    type="button"
                    x-on:click="alternarHorario('{{ $key }}')"
                    :aria-pressed="slot === '{{ $key }}'"
                    class="departure-slot flex h-9 items-center justify-center gap-1.5 rounded-full border px-3 text-xs font-semibold transition-colors"
                >
                    <span class="material-symbols-outlined text-base" aria-hidden="true" x-text="slot === '{{ $key }}' ? 'check_circle' : '{{ $icon }}'">{{ $icon }}</span>
                    {{ $label }}
                </button>

            @endforeach

        </div>

    </div>

    <div class="space-y-3 border-t border-slate-100 pt-5">

        <h3 class="flex items-center gap-2 text-sm font-bold text-[#091C3B]">
            <span class="material-symbols-outlined text-lg text-[#0091FF]" aria-hidden="true" x-text="transporte === 'carro' ? 'directions_car' : 'airline_seat_recline_extra'"></span>
            <span x-text="transporte === 'todos' ? 'Tipo de Servicio' : transporte === 'autobus' ? 'Servicio de autobús' : 'Tipo de Vehiculo'"></span>
        </h3>

        <div class="space-y-1">

            @foreach (['autobus' => \App\Models\Transporte::ASIENTO_BUS, 'carro' => \App\Models\Transporte::ASIENTO_CARRO] as $mode => $options)

                @foreach ($options as $value => $label)

                    <label x-show="transporte === 'todos' || transporte === '{{ $mode }}'" class="flex cursor-pointer items-center gap-3 rounded-lg px-2 py-2 text-sm text-slate-600 transition hover:bg-[#0091FF]/10">

                        <input type="checkbox" value="{{ $value }}" x-model="types" class="size-4 rounded border-slate-300 accent-[#0091FF]">

                        {{ $label }}
                    </label>

                @endforeach

            @endforeach

        </div>

    </div>

    <div class="space-y-3 border-t border-slate-100 pt-5">

        <h3 class="flex items-center gap-2 text-sm font-bold text-[#091C3B]">
            <span class="material-symbols-outlined text-lg text-[#0091FF]" aria-hidden="true">payments</span>
            Precio por persona
        </h3>

        <div class="grid grid-cols-2 gap-3">

            @foreach (['minUsd' => 'Desde', 'maxUsd' => 'Hasta'] as $field => $label)

                <div>

                    <label for="{{ $filterId }}-{{ $field }}" class="text-xs font-medium text-slate-500">{{ $label }}</label>

                    <div class="relative mt-1.5">

                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400">$</span>

                        <input id="{{ $filterId }}-{{ $field }}" type="number" min="0" step="0.01" x-model.debounce.400ms="{{ $field }}" class="h-10 w-full rounded-xl border border-slate-200 bg-slate-50 pl-6 pr-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#0091FF]/10">

                    </div>

                </div>

            @endforeach

        </div>

        <p class="text-[11px] text-slate-400">Importes en USD.</p>

    </div>

</div>
