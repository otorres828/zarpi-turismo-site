<div>

    @if (in_array($pathname, ['/checkout/pasajeros', '/checkout/pagar']))

        <header
            class="sticky top-0 z-50 w-full border-b border-[#f0f3f4] dark:border-[#2d3439] bg-slate-50/80 dark:bg-background-dark/80 backdrop-blur-md">

            <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">

                <div class="flex items-center gap-4">

                    <a
                        href="{{ $pathname === '/checkout/pagar' ? '/checkout/pasajeros' : '/viaje?' . http_build_query(['id' => session('selection.trip.id'), 'origen' => session('selection.origen'), 'destino' => session('selection.destino'), 'fecha' => session('selection.fecha')]) }}"
                        wire:navigate class="p-2 rounded-full hover:bg-slate-100" aria-label="Volver"><span
                            class="material-symbols-outlined">arrow_back</span></a>

                    <div class="flex items-center gap-2 text-sm font-medium">

                        <span>Resumen</span><span
                            class="material-symbols-outlined text-xs">chevron_right</span><span
                            class="{{ $pathname === '/checkout/pasajeros' ? 'text-primary' : '' }}">Pasajeros</span><span
                            class="material-symbols-outlined text-xs">chevron_right</span><span
                            class="{{ $pathname === '/checkout/pagar' ? 'text-primary' : '' }}">Pago</span>

                    </div>

                </div>

                <span
                    class="hidden sm:inline text-sm font-semibold bg-primary/10 text-primary px-3 py-1 rounded-full">{{ session('selection.trip.operator', 'Parada') }}</span>

            </div>

        </header>

    @elseif(in_array($pathname, ['/resultados', '/viaje']))

        @include('partials.result-header')

    @else

        @include('partials.header')

    @endif

</div>
