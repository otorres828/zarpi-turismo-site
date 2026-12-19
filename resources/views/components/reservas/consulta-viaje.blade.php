{{-- TU VIAJE — Horarios y fechas de la salida contratada. --}}
@props(['programacion', 'agencia', 'destino'])

@php
    $salida = $programacion['hora_salida'] ?? null;
    $fin = $programacion['hora_finalizacion'] ?? null;
    $punto = $programacion['encuentro']['nombre'] ?? null;
    $direccion = $programacion['encuentro']['direccion'] ?? null;
    $indicaciones = $programacion['instrucciones'] ?? null;
@endphp

<section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

    <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 sm:px-6">

        <div class="flex min-w-0 items-center gap-3">

            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-50 text-[#0091FF]">

                <span class="material-symbols-outlined" aria-hidden="true">explore</span>

            </div>

            <div class="min-w-0">

                <h2 class="font-bold text-slate-950">Tu viaje</h2>
                <p class="mt-0.5 break-words text-xs text-slate-600">

                    @if ($agencia){{ $agencia }} · @endif{{ $programacion['nombre'] }}
                </p>

            </div>

        </div>

        @if ($destino)

            <span class="rounded-full bg-blue-50 px-3 py-1.5 text-xs font-bold text-[#0077D4]">{{ $destino }}</span>

        @endif

    </header>

    <div class="p-5 sm:p-6">

        @if ($salida || $fin)

            <div class="grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)] items-start gap-3 sm:grid-cols-[minmax(0,1fr)_120px_minmax(0,1fr)]">

                <div>

                    @if ($salida)

                        <p class="text-xl font-black tracking-tight text-slate-950 sm:text-2xl">{{ $salida }}</p>

                    @endif

                    @if ($punto)

                        <p class="mt-2 break-words text-sm font-bold text-slate-900">{{ $punto }}</p>

                    @endif

                    <p class="mt-1 text-xs text-slate-600">Salida</p>

                </div>

                <div class="hidden items-center pt-4 sm:flex" aria-hidden="true">

                    <span class="h-2.5 w-2.5 shrink-0 rounded-full border-2 border-[#0091FF] bg-white"></span>
                    <span class="h-px flex-1 bg-blue-200"></span>

                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-50 text-[#0091FF]">

                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>

                    </div>

                    <span class="h-px flex-1 bg-blue-200"></span>
                    <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-[#0091FF]"></span>

                </div>

                <div class="text-right">

                    @if ($fin)

                        <p class="text-xl font-black tracking-tight text-slate-950 sm:text-2xl">{{ $fin }}</p>

                    @endif

                    <p class="mt-2 text-sm font-bold text-slate-900">Finalización del viaje</p>

                    @if ($destino)

                        <p class="mt-1 break-words text-xs text-slate-600">{{ $destino }}</p>

                    @endif

                </div>

            </div>

        @endif

        @if ($programacion['fecha_salida'] || $programacion['fecha_finalizacion'])

            <dl @class(['grid gap-3 sm:grid-cols-2', 'mt-6 border-t border-slate-100 pt-5' => $salida || $fin])>

                @foreach (['fecha_salida' => ['Fecha de salida', 'calendar_month'], 'fecha_finalizacion' => ['Fecha de finalización', 'flag']] as $campo => [$etiqueta, $icono])

                    @if ($programacion[$campo])

                        @php
                            $fecha = \Carbon\CarbonImmutable::parse($programacion[$campo])->locale('es');
                        @endphp

                        <div class="flex items-center gap-3 rounded-2xl bg-[#f5f7f9] p-4">

                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-[#0091FF] shadow-sm">

                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $icono }}</span>

                            </div>

                            <div>

                                <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-600">{{ $etiqueta }}</dt>
                                <dd class="mt-0.5 text-sm font-bold text-slate-800">
                                    <time datetime="{{ $programacion[$campo] }}" title="{{ $fecha->format('d/m/Y') }}">{{ $fecha->translatedFormat('D j M Y') }}</time>
                                </dd>

                            </div>

                        </div>

                    @endif

                @endforeach

            </dl>

        @endif

        @if ($punto || $direccion || filled($indicaciones))

            <details class="mt-5 rounded-2xl border border-slate-200 px-4 py-3 text-sm">

                <summary class="cursor-pointer font-semibold text-slate-900">Punto de encuentro e indicaciones</summary>
                <dl class="mt-3 space-y-3">

                    @if ($punto || $direccion)

                        <div>

                            <dt class="font-bold text-slate-900">Punto de encuentro</dt>
                            <dd class="mt-1 break-words text-slate-700">{{ collect([$punto, $direccion])->filter()->implode(' · ') }}</dd>

                        </div>

                    @endif

                    @if (filled($indicaciones))

                        <div>

                            <dt class="font-bold text-slate-900">Indicaciones</dt>
                            <dd class="mt-1 whitespace-pre-line break-words text-slate-700">{{ $indicaciones }}</dd>

                        </div>

                    @endif

                </dl>

            </details>

        @endif

    </div>

</section>
