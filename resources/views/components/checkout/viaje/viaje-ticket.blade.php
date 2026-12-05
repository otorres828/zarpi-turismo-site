@props(['reserva'])

@php
    $fechaSalida = \Carbon\CarbonImmutable::parse(
        $reserva['horarios']['fecha_salida']
    );

    $fechaLlegada = !empty($reserva['horarios']['fecha_llegada'])
        ? \Carbon\CarbonImmutable::parse($reserva['horarios']['fecha_llegada'])
        : null;
@endphp

<section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

    {{-- Header --}}
    <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-5 sm:px-6">

        <div class="flex items-center gap-3">

            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-[#0091FF]">

                <span class="material-symbols-outlined">
                    {{ $reserva['empresa']['icono_transporte'] }}
                </span>

            </div>

            <div>

                <h2 class="font-bold text-slate-950">
                    Tu viaje
                </h2>

                <p class="mt-0.5 text-xs text-slate-500">
                    {{ $reserva['empresa']['nombre'] }}
                    ·
                    {{ $reserva['empresa']['servicio'] }}
                </p>

            </div>

        </div>

        <span class="rounded-full bg-blue-50 px-3 py-1.5 text-xs font-bold text-[#0091FF]">
            Ida
        </span>

    </div>

    {{-- Ruta --}}
    <div class="p-5 sm:p-6">

        <div class="grid grid-cols-[minmax(0,1fr)_80px_minmax(0,1fr)] items-start gap-3 sm:grid-cols-[minmax(0,1fr)_120px_minmax(0,1fr)]">

            {{-- Origen --}}
            <div>

                <p class="text-2xl font-black tracking-tight text-slate-950">
                    {{ $reserva['horarios']['hora_salida'] }}
                </p>

                <p class="mt-2 text-sm font-bold text-slate-900">
                    {{ $reserva['terminales']['origen'] }}
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    Salida
                </p>

            </div>

            {{-- Línea --}}
            <div class="pt-4">

                <div class="flex items-center">

                    <span class="h-2.5 w-2.5 rounded-full border-2 border-[#0091FF] bg-white"></span>

                    <span class="h-px flex-1 bg-blue-200"></span>

                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-50 text-[#0091FF]">

                        <span class="material-symbols-outlined text-[18px]">
                            arrow_forward
                        </span>

                    </div>

                    <span class="h-px flex-1 bg-blue-200"></span>

                    <span class="h-2.5 w-2.5 rounded-full bg-[#0091FF]"></span>

                </div>

            </div>

            {{-- Destino --}}
            <div class="text-right">

                <p class="text-2xl font-black tracking-tight text-slate-950">
                    {{ $reserva['horarios']['hora_llegada'] }}
                </p>

                <p class="mt-2 text-sm font-bold text-slate-900">
                    {{ $reserva['terminales']['destino'] }}
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    Llegada
                </p>

            </div>

        </div>

        {{-- Fechas --}}
        <div class="mt-6 grid gap-3 border-t border-slate-100 pt-5 sm:grid-cols-2">

            <div class="flex items-center gap-3 rounded-2xl bg-slate-50 p-4">

                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white text-[#0091FF] shadow-sm">

                    <span class="material-symbols-outlined text-[20px]">
                        calendar_month
                    </span>

                </div>

                <div>

                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                        Fecha de salida
                    </p>

                    <p class="mt-0.5 text-sm font-bold text-slate-800">
                        {{ $fechaSalida->locale('es')->translatedFormat('D d M Y') }}
                    </p>

                </div>

            </div>

            @if ($fechaLlegada)

                <div class="flex items-center gap-3 rounded-2xl bg-slate-50 p-4">

                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-white text-[#0091FF] shadow-sm">

                        <span class="material-symbols-outlined text-[20px]">
                            flag
                        </span>

                    </div>

                    <div>

                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                            Fecha de llegada
                        </p>

                        <p class="mt-0.5 text-sm font-bold text-slate-800">
                            {{ $fechaLlegada->locale('es')->translatedFormat('D d M Y') }}
                        </p>

                    </div>

                </div>

            @endif

        </div>

    </div>

</section>