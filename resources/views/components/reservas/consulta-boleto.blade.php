{{-- BOLETO DE VIAJE — Tarjeta de pasajero con talón de código QR. --}}
@props(['pasajero', 'numero', 'pagada'])

@php
    $nombre = trim(($pasajero['nombre'] ?? '').' '.($pasajero['apellido'] ?? '')) ?: 'Pasajero '.$numero;
    $tipo = match ($pasajero['tipo_pasajero'] ?? null) {
        'adulto' => 'Adulto',
        'nino' => 'Niño',
        'infante' => 'Infante',
        default => null,
    };
    $qr = $pasajero['qr'] ?? null;
@endphp

<article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md">
    <div @class(['grid', 'lg:grid-cols-[minmax(0,1fr)_220px]' => $pagada])>
        <div class="min-w-0 p-5 sm:p-6">
            <div class="flex items-start gap-4">
                <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-blue-50 text-base font-black text-[#0091FF]" aria-hidden="true">
                    {{ mb_strtoupper(mb_substr($nombre, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-slate-600">Pasajero {{ $numero }}</p>
                    <h3 class="mt-1 break-words text-base font-black text-slate-950">{{ $nombre }}</h3>
                    @if ($tipo)
                        <p class="mt-1 text-xs text-slate-600">{{ $tipo }}</p>
                    @endif
                </div>
            </div>

            @if ($pagada || $pasajero['gratuito'])
                <div class="mt-6 flex flex-wrap gap-2">
                    @if ($pagada && isset($pasajero['pasaje_id']))
                        <span class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-3 py-2 text-xs font-semibold text-blue-800">
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">confirmation_number</span>
                            Boleto #{{ $pasajero['pasaje_id'] }}
                        </span>
                    @endif
                    @if ($pasajero['gratuito'])
                        <span class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-3 py-2 text-xs font-semibold text-blue-800">
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">child_care</span>
                            Sin cargo adicional
                        </span>
                    @endif
                </div>
            @endif
        </div>

        @if ($pagada)
            <div class="relative border-t border-dashed border-slate-200 bg-slate-50/70 p-5 lg:border-l lg:border-t-0">
                <span class="absolute -left-3 -top-3 hidden h-6 w-6 rounded-full border border-slate-200 bg-[#f5f7f9] lg:block" aria-hidden="true"></span>
                <span class="absolute -bottom-3 -left-3 hidden h-6 w-6 rounded-full border border-slate-200 bg-[#f5f7f9] lg:block" aria-hidden="true"></span>

                <div class="flex h-full flex-col items-center justify-center text-center">
                    @if ($qr)
                        <div class="rounded-2xl bg-white p-3 shadow-sm ring-1 ring-slate-200">
                            <img src="{{ $qr }}" alt="Boleto QR de {{ $nombre }}" width="128" height="128" class="h-32 w-32 object-contain">
                        </div>
                        <p class="mt-2 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-600">Código de abordaje</p>
                        <a href="{{ $qr }}" download="boleto-{{ $numero }}.svg"
                            class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-[11px] font-bold text-slate-800 transition hover:border-blue-400 hover:text-blue-700">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
                            Descargar QR
                        </a>
                    @else
                        <p class="text-sm text-slate-600">Código QR aún no disponible.</p>
                    @endif
                </div>
            </div>
        @endif
    </div>
</article>
