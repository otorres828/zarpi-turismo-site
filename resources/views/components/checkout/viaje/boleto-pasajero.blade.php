@props([
    'pasajero',
    'mostrarQr' => false,
    'numero' => 1,
])

@php
    $nombre = trim(
        ($pasajero['nombre'] ?? '') . ' ' . ($pasajero['apellido'] ?? '')
    );

    $nombre = $nombre ?: 'Pasajero ' . $numero;

    $tipo = match ($pasajero['tipo_pasajero'] ?? null) {
        'adulto' => 'Adulto',
        'nino' => 'Niño',
        'infante' => 'Infante',
        default => null,
    };

    $tieneQr =
        $mostrarQr &&
        is_string($pasajero['qr'] ?? null) &&
        $pasajero['qr'] !== '';

    $googleWalletUrl =
        is_string($pasajero['google_wallet'] ?? null) &&
        $pasajero['google_wallet'] !== ''
            ? $pasajero['google_wallet']
            : null;

    $bgAsiento = $tieneQr && $googleWalletUrl ? 'bg-blue-100' : 'bg-amber-50';
    $textAsiento = $tieneQr && $googleWalletUrl ? 'text-blue-500' : 'text-amber-70';

@endphp

<article class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md">

    <div class="grid lg:grid-cols-[minmax(0,1fr)_220px]">

        {{-- Datos --}}
        <div class="p-5 sm:p-6">

            <div class="flex items-start gap-4">

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-base font-black text-[#0091FF]">
                    {{ mb_strtoupper(mb_substr($nombre, 0, 1)) }}
                </div>

                <div class="min-w-0">

                    <p class="text-[11px] font-bold uppercase tracking-[0.1em] text-slate-400">
                        Pasajero {{ $numero }}
                    </p>

                    <h3 class="mt-1 truncate text-base font-black text-slate-950">
                        {{ $nombre }}
                    </h3>

                    @if ($tipo || !empty($pasajero['documento_identidad']))

                        <div class="mt-1 flex flex-wrap items-center gap-1.5 text-xs text-slate-500">

                            @if ($tipo)
                                <span>{{ $tipo }}</span>
                            @endif

                            @if ($tipo && !empty($pasajero['documento_identidad']))
                                <span class="text-slate-300">•</span>
                            @endif

                            @if (!empty($pasajero['documento_identidad']))
                                <span>
                                    V-{{ $pasajero['documento_identidad'] }}
                                </span>
                            @endif

                        </div>

                    @endif

                </div>

            </div>

            <div class="mt-6 flex flex-wrap gap-3">

                @if (array_key_exists('con_asiento', $pasajero))

                    @if ($pasajero['con_asiento'])

                        <div class="inline-flex items-center gap-2 rounded-xl {{ $bgAsiento }} px-3 py-2 text-xs font-bold {{ $textAsiento }}">

                            <span class="material-symbols-outlined text-[17px]">
                                airline_seat_recline_normal
                            </span>

                            @if ($tieneQr && $googleWalletUrl)
                                
                                Asiento {{ $pasajero['numero_asiento'] ?? 'asignado' }}

                            @else

                                El asiento se asignará al momento de la confirmacion de la reserva.

                            @endif

                        </div>

                    @else

                        <div class="inline-flex items-center gap-2 rounded-xl {{ $bgAsiento }}  px-3 py-2 text-xs font-bold {{ $textAsiento }}">

                            <span class="material-symbols-outlined text-[17px]">
                                child_friendly
                            </span>

                            Sin asiento

                        </div>

                    @endif

                @endif

                @if (!empty($pasajero['pasaje_id']) && $tieneQr && $googleWalletUrl)

                    <div class="inline-flex items-center gap-2 rounded-xl {{ $bgAsiento }} px-3 py-2 text-xs font-medium {{ $textAsiento }}">

                        <span class="material-symbols-outlined text-[17px]">
                            confirmation_number
                        </span>

                        Pasaje #{{ $pasajero['pasaje_id'] }}

                    </div>

                @endif

            </div>

        </div>

        {{-- QR --}}
        @if ($tieneQr && $googleWalletUrl)

            <div class="relative border-t border-dashed border-slate-200 bg-slate-50/70 p-5 lg:border-l lg:border-t-0">

                {{-- círculos simulando ticket --}}
                <span class="absolute -left-3 -top-3 hidden h-6 w-6 rounded-full border border-slate-200 bg-slate-50 lg:block"></span>
                <span class="absolute -bottom-3 -left-3 hidden h-6 w-6 rounded-full border border-slate-200 bg-slate-50 lg:block"></span>

                <div class="flex h-full flex-col items-center justify-center">

                    @if ($tieneQr)

                        <div class="rounded-2xl bg-white p-3 shadow-sm ring-1 ring-slate-200">

                            <img
                                src="{{ $pasajero['qr'] }}"
                                alt="Código QR del pasaje de {{ $nombre }}"
                                width="128"
                                height="128"
                                class="h-32 w-32 object-contain"
                            >

                        </div>

                        <p class="mt-2 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">
                            Código de abordaje
                        </p>

                    @endif

                    @if ($googleWalletUrl)

                        <a
                            href="{{ $googleWalletUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-[11px] font-bold text-slate-800 transition hover:border-[#4285F4] hover:text-[#4285F4]"
                        >

                            <span class="flex overflow-hidden rounded-sm" aria-hidden="true">
                                <span class="h-3 w-1.5 bg-[#4285F4]"></span>
                                <span class="h-3 w-1.5 bg-[#34A853]"></span>
                                <span class="h-3 w-1.5 bg-[#FBBC05]"></span>
                                <span class="h-3 w-1.5 bg-[#EA4335]"></span>
                            </span>

                            Añadir a Google Wallet

                        </a>

                    @endif

                </div>

            </div>

        @endif

    </div>

</article>