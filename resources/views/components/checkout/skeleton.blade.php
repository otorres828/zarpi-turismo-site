{{-- Estructura de carga compartida por pasajeros y pago. --}}
@props(['pasajeros' => false])
<div role="status" aria-live="polite" aria-busy="true">

    <span class="sr-only">{{ $pasajeros ? 'Cargando los pasajeros y el resumen…' : 'Cargando los datos para pagar…' }}</span>

    <div aria-hidden="true" class="grid items-start gap-6 motion-safe:animate-pulse lg:grid-cols-3">

        @if ($pasajeros)
            <div class="space-y-6 lg:col-span-2">

                <div class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6">

                    <div class="h-5 w-48 rounded bg-slate-100"></div>
                    <div class="h-3 w-2/3 rounded bg-slate-100"></div>

                    @for ($indice = 0; $indice < 3; $indice++)
                        <div class="flex items-center gap-4 rounded-2xl border border-slate-100 p-4">

                            <div class="h-5 w-5 shrink-0 rounded bg-slate-100"></div>
                            <div class="flex-1 space-y-3">

                                <div class="h-4 w-1/2 rounded bg-slate-100"></div>
                                <div class="h-3 w-1/3 rounded bg-slate-100"></div>

                            </div>

                        </div>
                    @endfor

                    <div class="h-4 w-40 rounded bg-slate-100"></div>

                </div>

                <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6">

                    <div class="h-5 w-48 rounded bg-slate-100"></div>
                    <div class="h-3 w-3/4 rounded bg-slate-100"></div>

                </div>

            </div>
        @else
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white lg:col-span-2">

            <div class="flex justify-center gap-6 border-b border-slate-100 p-6">

                <div class="h-12 w-28 rounded-xl bg-slate-100"></div>
                <div class="h-12 w-28 rounded-xl bg-slate-100"></div>

            </div>

            <div class="space-y-5 p-5 sm:p-6">

                <div class="h-5 w-48 rounded bg-slate-100"></div>
                <div class="h-3 w-3/4 rounded bg-slate-100"></div>

                <div class="grid gap-3 sm:grid-cols-2">

                    @for ($indice = 0; $indice < 6; $indice++)
                        <div class="space-y-3 rounded-2xl border border-slate-100 p-4">

                            <div class="h-2 w-20 rounded bg-slate-100"></div>
                            <div class="h-4 w-3/4 rounded bg-slate-100"></div>

                        </div>
                    @endfor

                </div>

                <div class="grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">

                    <div class="h-12 rounded-xl bg-slate-100"></div>
                    <div class="h-12 rounded-xl bg-slate-100"></div>

                </div>

            </div>

        </div>
        @endif

        <div class="space-y-6">

            @for ($indice = 0; $indice < ($pasajeros ? 2 : 3); $indice++)
                <div class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 {{ $indice === 0 ? 'hidden lg:block' : '' }}">

                    <div class="h-5 w-3/4 rounded bg-slate-100"></div>
                    <div class="h-3 w-full rounded bg-slate-100"></div>
                    <div class="h-3 w-2/3 rounded bg-slate-100"></div>
                    <div class="h-10 rounded-xl bg-slate-100"></div>

                </div>
            @endfor

        </div>

    </div>

</div>
