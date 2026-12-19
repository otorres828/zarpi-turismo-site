{{-- Tarjetas de carga del listado de viajes. --}}

<div aria-busy="true" class="space-y-4 motion-safe:animate-pulse">

    <span class="sr-only">Buscando viajes disponibles…</span>

    <div aria-hidden="true" class="flex justify-between rounded-2xl bg-white p-4">

        <div class="h-5 w-1/2 rounded bg-slate-100"></div>

        <div class="h-5 w-24 rounded bg-slate-100"></div>

    </div>

    @for ($indice = 0; $indice < 3; $indice++)

        <div aria-hidden="true" class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-6 sm:grid-cols-[1fr_1fr_160px]">

            <div class="flex items-center gap-4">

                <div class="h-14 w-14 shrink-0 rounded-2xl bg-slate-100"></div>

                <div class="w-full space-y-3">

                    <div class="h-4 w-3/4 rounded bg-slate-100"></div>

                    <div class="h-3 w-1/2 rounded bg-slate-100"></div>

                </div>

            </div>

            <div class="flex items-center justify-between gap-4">

                <div class="h-7 w-20 rounded bg-slate-100"></div>

                <div class="h-1 flex-1 rounded bg-slate-100"></div>

                <div class="h-7 w-20 rounded bg-slate-100"></div>

            </div>

            <div class="space-y-3 sm:border-l sm:border-slate-100 sm:pl-5">

                <div class="ml-auto h-7 w-24 rounded bg-slate-100"></div>

                <div class="h-11 rounded-full bg-slate-100"></div>

            </div>

        </div>

    @endfor

</div>
