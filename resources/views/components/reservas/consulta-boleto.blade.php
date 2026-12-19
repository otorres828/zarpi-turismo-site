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
    $documento = $pasajero['documento_identidad'] ?? null;
    $qr = $pasajero['qr'] ?? null;
    $wallet = $pasajero['google_wallet'] ?? null;
@endphp

<article class="consulta-boleto overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md">

    <div @class(['grid', 'consulta-boleto__cuerpo--con-talon' => $pagada])>

        <div class="min-w-0 p-5 sm:p-6">

            <div class="flex items-start gap-4">

                <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-blue-50 text-base font-black text-[#0091FF]" aria-hidden="true">

                    {{ mb_strtoupper(mb_substr($nombre, 0, 1)) }}

                </div>

                <div class="min-w-0">

                    <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-slate-600">Pasajero {{ $numero }}</p>
                    <h3 class="mt-1 break-words text-base font-black text-slate-950">{{ $nombre }}</h3>

                    @if (filled($tipo) || filled($documento))

                        <p class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-sm text-slate-600">

                            @if (filled($tipo))

                                <span>{{ $tipo }}</span>

                            @endif

                            @if (filled($tipo) && filled($documento))

                                <span class="text-slate-400" aria-hidden="true">·</span>

                            @endif

                            @if (filled($documento))

                                <span class="break-all" aria-label="Documento de identidad {{ $documento }}">{{ $documento }}</span>

                            @endif

                        </p>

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

            <div class="consulta-boleto__talon relative bg-slate-50/70 p-5">

                <div class="flex h-full flex-col items-center justify-center text-center">

                    @if ($qr)

                        <div class="rounded-2xl bg-white p-3 shadow-sm ring-1 ring-slate-200">

                            <img src="{{ $qr }}" alt="Boleto QR de {{ $nombre }}" width="128" height="128" class="h-32 w-32 object-contain">

                        </div>

                        <p class="mt-2 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-600">Código de abordaje</p>

                        @if ($wallet)

                            <a href="{{ $wallet }}" target="_blank" rel="noopener noreferrer"
                                class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-bold text-slate-800 transition hover:border-blue-400 hover:text-blue-700">
                                <span class="h-3 w-6 shrink-0 rounded-sm bg-[linear-gradient(90deg,#4285F4_25%,#34A853_25%_50%,#FBBC05_50%_75%,#EA4335_75%)]" aria-hidden="true"></span>
                                Añadir a Google Wallet
                            </a>

                        @else

                            <button type="button" disabled title="Google Wallet no está disponible"
                                class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-slate-500">
                                <span class="h-3 w-6 shrink-0 rounded-sm bg-[linear-gradient(90deg,#4285F4_25%,#34A853_25%_50%,#FBBC05_50%_75%,#EA4335_75%)] opacity-60" aria-hidden="true"></span>
                                Añadir a Google Wallet
                            </button>

                            <p class="mt-2 break-words text-xs text-slate-600">
                                {{ $pasajero['google_wallet_error'] ?? 'No pudimos generar el pase de Google Wallet.' }}
                            </p>

                        @endif

                        <a href="{{ $qr }}" download="boleto-{{ $numero }}.svg"
                            class="mt-2 inline-flex items-center justify-center gap-1.5 rounded-lg px-2 py-1 text-[11px] font-semibold text-slate-600 hover:text-blue-700">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">download</span>
                            Descargar QR
                        </a>

                    @else

                        <p class="text-sm text-slate-600">Este boleto todavía no tiene un código de abordaje asignado.</p>

                    @endif

                </div>

            </div>

        @endif

    </div>

</article>
