@props(['pasajeros', 'mostrarQr' => false])

<section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    {{-- Header --}}
    <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">

        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-[#0091FF]">
            <span class="material-symbols-outlined" aria-hidden="true">
                group
            </span>
        </div>

        <div>
            <h2 class="text-base font-bold text-slate-900 sm:text-lg">
                Pasajeros
            </h2>

            <p class="text-xs text-slate-500">
                Información de los viajeros de la reserva
            </p>
        </div>

        <span class="ml-auto inline-flex h-8 min-w-8 items-center justify-center rounded-full bg-blue-50 px-2.5 text-xs font-bold text-[#0091FF]">
            {{ count($pasajeros) }}
        </span>

    </div>

    {{-- Pasajeros --}}
    <div class="divide-y divide-slate-100">

        @forelse ($pasajeros as $pasajero)

            @php
                $nombre = trim(
                    ($pasajero['nombre'] ?? '') . ' ' . ($pasajero['apellido'] ?? '')
                );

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
                    is_string($pasajero['google_wallet'] ?? null)
                    ? $pasajero['google_wallet']
                    : null;
            @endphp

            <article class="p-5 sm:p-6">

                <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">

                    {{-- Información --}}
                    <div class="min-w-0 flex-1">

                        <div class="flex flex-wrap items-center gap-2">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-bold text-slate-600">
                                {{ mb_strtoupper(mb_substr($nombre ?: 'P', 0, 1)) }}
                            </div>

                            <div class="min-w-0">

                                <p class="truncate text-sm font-bold text-slate-900 sm:text-base">
                                    {{ $nombre ?: 'Pasajero ' . $loop->iteration }}
                                </p>

                                @if ($tipo || !empty($pasajero['documento_identidad']))
                                    <div class="mt-0.5 flex flex-wrap items-center gap-1.5 text-xs text-slate-500">

                                        @if ($tipo)
                                            <span>{{ $tipo }}</span>
                                        @endif

                                        @if ($tipo && !empty($pasajero['documento_identidad']))
                                            <span class="text-slate-300">•</span>
                                        @endif

                                        @if (!empty($pasajero['documento_identidad']))
                                            <span>
                                                {{ $pasajero['documento_identidad'] }}
                                            </span>
                                        @endif

                                    </div>
                                @endif

                            </div>

                        </div>

                        {{-- Asiento --}}
                        @if (array_key_exists('con_asiento', $pasajero))

                            <div class="mt-4">

                                @if ($pasajero['con_asiento'])

                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">

                                        <span class="material-symbols-outlined text-[16px]">
                                            airline_seat_recline_normal
                                        </span>

                                        Con asiento

                                        @if (isset($pasajero['numero_asiento']))
                                            <span class="font-bold">
                                                · {{ $pasajero['numero_asiento'] }}
                                            </span>
                                        @endif

                                    </span>

                                @else

                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500">

                                        <span class="material-symbols-outlined text-[16px]">
                                            airline_seat_recline_normal
                                        </span>

                                        Sin asiento

                                    </span>

                                @endif

                            </div>

                        @endif

                    </div>

                    {{-- QR + acciones --}}
                    @if ($tieneQr || $googleWalletUrl)

                        <div class="flex shrink-0 flex-col gap-3 sm:flex-row lg:flex-col">

                            @if ($tieneQr)

                                <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">

                                    <img
                                        src="{{ $pasajero['qr'] }}"
                                        alt="Código QR del pasaje de {{ $nombre ?: 'Pasajero ' . $loop->iteration }}"
                                        width="144"
                                        height="144"
                                        class="h-36 w-36 object-contain"
                                    >

                                    <p class="mt-2 text-center text-[11px] font-medium text-slate-400">
                                        Código de abordaje
                                    </p>

                                </div>

                            @endif

                            @if ($googleWalletUrl)

                                <a
                                    href="{{ $googleWalletUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-black px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2"
                                >

                                    <span class="material-symbols-outlined text-[20px]">
                                        wallet
                                    </span>

                                    Añadir a Google Wallet

                                </a>

                            @endif

                        </div>

                    @endif

                </div>

            </article>

        @empty

            <div class="px-6 py-10 text-center">

                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <span class="material-symbols-outlined">
                        person_off
                    </span>
                </div>

                <p class="mt-3 text-sm font-semibold text-slate-700">
                    No hay pasajeros
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    Esta reserva no tiene pasajeros registrados.
                </p>

            </div>

        @endforelse

    </div>

</section>