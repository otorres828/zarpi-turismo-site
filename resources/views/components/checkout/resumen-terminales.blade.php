@props(['reserva', 'mostrarDetalles' => true])

<section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="mb-5 flex items-center justify-between gap-3">

        <h2 class="flex items-center gap-2 text-lg font-bold"><span class="material-symbols-outlined text-[#0091FF]"
                aria-hidden="true">{{ $reserva['empresa']['icono_transporte'] }}</span>Tu viaje de ida</h2>
        @if ($mostrarDetalles)
        <a href="{{ route('trip', ['programacion_tramo_id' => $reserva['tarifa_id']]) }}" wire:navigate
            class="shrink-0 text-xs font-semibold text-[#0091FF] hover:underline">Ver detalles</a>
        @endif

    </div>

    <p class="mb-4 text-xs font-semibold text-slate-500">{{ $reserva['empresa']['nombre'] }} ·
        {{ $reserva['empresa']['servicio'] }}</p>

    <div class="grid grid-cols-[1fr_auto_1fr] items-start gap-3">

        <div>

            <p class="text-lg font-bold">{{ $reserva['horarios']['hora_salida'] }}</p>
            <p class="mt-1 text-xs leading-relaxed text-slate-500">{{ $reserva['terminales']['origen'] }}</p>

        </div>

        <span class="material-symbols-outlined text-[#0091FF]" aria-hidden="true">arrow_forward</span>

        <div class="text-right">

            <p class="text-lg font-bold">{{ $reserva['horarios']['hora_llegada'] }}</p>
            <p class="mt-1 text-xs leading-relaxed text-slate-500">{{ $reserva['terminales']['destino'] }}</p>

        </div>

    </div>

    <p class="mt-5 flex items-center gap-2 border-t border-slate-100 pt-4 text-sm text-slate-500"><span class="material-symbols-outlined text-lg" aria-hidden="true">calendar_month</span>{{ \Carbon\CarbonImmutable::parse($reserva['horarios']['fecha_salida'])->format('d/m/Y') }}</p>

</section>
