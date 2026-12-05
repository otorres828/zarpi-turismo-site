@props(['detalle'])

<section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" aria-label="Itinerario">

    <h2 class="mb-8 text-base font-bold">Cronograma del viaje</h2>

    <div class="relative ml-2 border-l border-slate-200 pl-6">

        @foreach (['origen' => ['Salida', 'hora_salida', 'fecha_salida'], 'destino' => ['Llegada', 'hora_llegada', 'fecha_llegada']] as $terminal => [$etiqueta, $hora, $fecha])

            <div class="relative">

                <span class="absolute -left-[31px] top-2 size-3 rounded-full border-2 border-white {{ $terminal === 'origen' ? 'bg-[#0091FF]' : 'bg-slate-400' }}" aria-hidden="true"></span>

                <div class="flex flex-wrap items-baseline gap-3">

                    <p class="text-2xl font-extrabold {{ $terminal === 'origen' ? 'text-[#0091FF]' : '' }}">{{ $detalle[$hora] }}</p>
                    <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($detalle[$fecha])->format('d/m/Y') }}</p>

                </div>

                <h3 class="mt-2 text-base font-bold">{{ $detalle['terminal_'.$terminal] }}</h3>
                @if ($detalle['direccion_'.$terminal])
                    <p class="mt-1 text-sm leading-relaxed text-slate-500">{{ $detalle['direccion_'.$terminal] }}</p>
                @endif

                <p class="mt-2 text-xs font-semibold text-slate-400">{{ $etiqueta }}</p>

            </div>

            @if ($loop->first)

                <div class="relative flex items-center gap-3 py-10 sm:py-12">

                    <span class="material-symbols-outlined absolute -left-[35px] bg-white text-lg text-slate-300" aria-hidden="true">schedule</span>
                    <span class="h-px flex-1 bg-slate-100"></span>
                    <span class="text-center text-[10px] font-semibold uppercase tracking-wider text-slate-400">Duración estimada: {{ $detalle['duracion'] }}</span>
                    <span class="h-px flex-1 bg-slate-100"></span>

                </div>

            @endif

        @endforeach

    </div>

</section>
