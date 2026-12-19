{{-- PAQUETES DE LA RESERVA — Tarjetas de los paquetes contratados. --}}
@props(['paquetes'])

@if ($paquetes)

    <section aria-labelledby="consulta-paquetes-titulo" class="space-y-3">

        <h2 id="consulta-paquetes-titulo" class="text-lg font-bold text-slate-950">Paquetes de la reserva</h2>

        @foreach ($paquetes as $paquete)

            <article class="flex flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm sm:flex-row">

                <div class="flex min-w-0 flex-1 items-center gap-3 p-5 sm:p-6">

                    <span class="material-symbols-outlined flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-[#0091FF]" aria-hidden="true">confirmation_number</span>
                    <h3 class="min-w-0 break-words font-bold text-slate-950">{{ $paquete['nombre'] ?? 'Paquete contratado' }}</h3>

                </div>

                @isset($paquete['cantidad'])

                    <div class="flex items-center border-t border-dashed border-slate-200 bg-slate-50 px-5 py-3 sm:min-w-36 sm:justify-center sm:border-l sm:border-t-0">

                        <span class="rounded-full bg-blue-100 px-3 py-1.5 text-xs font-bold text-blue-800">
                            {{ trans_choice('1 paquete|:count paquetes', $paquete['cantidad']) }}
                        </span>

                    </div>

                @endisset

            </article>

        @endforeach

    </section>

@endif

