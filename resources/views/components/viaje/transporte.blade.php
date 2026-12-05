@props(['detalle'])

<section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" aria-label="Transporte">

    <div class="flex items-center gap-4">

        @if (!empty($detalle['logo_empresa']))
            <img src="{{ $detalle['logo_empresa'] }}" alt="{{ $detalle['empresa'] }}" width="56" height="56" class="size-14 shrink-0 rounded-xl object-contain" loading="lazy" decoding="async">
        @else
            <span class="material-symbols-outlined flex size-14 items-center justify-center rounded-xl bg-[#0091FF]/10 text-3xl text-[#0091FF]" aria-hidden="true">{{ $detalle['icono_transporte'] }}</span>
        @endif

        <div>
            <h2 class="text-lg font-bold">{{ $detalle['empresa'] }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $detalle['servicio'] }} · {{ $detalle['modelo'] }}</p>
        </div>

    </div>

    @if (count($detalle['comodidades']))

        <div class="mt-6 border-t border-slate-100 pt-5">

            <h3 class="mb-3 text-sm font-bold">Comodidades del transporte</h3>

            <ul class="flex flex-wrap gap-2">
                @foreach ($detalle['comodidades'] as $comodidad)
                    <li class="rounded-lg bg-slate-50 px-3 py-2 text-sm text-slate-600">{{ $comodidad }}</li>
                @endforeach
            </ul>

        </div>

    @endif

    <div class="mt-6 flex items-center justify-between gap-4 border-t border-slate-100 pt-5 text-sm">

        <span class="text-slate-500">Equipaje permitido</span>
        <span class="text-right">Maleta <strong>23kg + Bolso de mano</strong></span>

    </div>

</section>
