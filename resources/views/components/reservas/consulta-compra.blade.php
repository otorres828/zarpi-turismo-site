{{-- RESUMEN DE COMPRA — Desglose y total en las monedas de la reserva. --}}
@props(['precios', 'pagada', 'cambio', 'cantidadPaquetes'])

@php
    $total = $precios['monto_total'];
@endphp

<section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

    <header class="border-b border-slate-100 px-5 py-5 sm:px-6">

        <h2 class="text-lg font-bold text-slate-950">Resumen de compra</h2>
        <p class="mt-1 text-xs text-slate-600">Detalle del importe de la reserva</p>

    </header>

    <div class="p-5 sm:p-6">

        <dl class="space-y-4">

            @foreach (['monto_paquete' => 'Paquetes', 'descuento_aplicado' => 'Descuento', 'tasa_servicio' => 'Tasa de servicio'] as $campo => $etiqueta)

                @php
                    $monto = $precios[$campo];
                    $descuento = $campo === 'descuento_aplicado';
                @endphp

                @if ($monto['usd'] !== null && ($campo === 'monto_paquete' || (float) $monto['usd'] > 0))

                    <div class="flex items-start justify-between gap-4">

                        <div>

                            <dt @class(['text-sm font-medium', 'text-emerald-700' => $descuento, 'text-slate-700' => ! $descuento])>{{ $etiqueta }}</dt>

                            @if ($campo === 'monto_paquete' && $cantidadPaquetes)

                                <p class="mt-1 text-xs text-slate-600">{{ trans_choice('1 paquete|:count paquetes', $cantidadPaquetes) }}</p>

                            @endif

                        </div>

                        <dd class="shrink-0 text-right">
                            <p @class(['text-sm font-bold', 'text-emerald-700' => $descuento, 'text-slate-900' => ! $descuento])>{{ $descuento ? '−' : '' }}USD {{ number_format((float) $monto['usd'], 2) }}</p>

                            @if ($monto['bs'] !== null)

                                <p class="mt-1 text-xs text-slate-600">{{ $descuento ? '−' : '' }}Bs. {{ number_format((float) $monto['bs'], 2, ',', '.') }}</p>

                            @endif

                        </dd>

                    </div>

                @endif

            @endforeach

            <div class="flex flex-wrap items-end justify-between gap-x-3 gap-y-1 border-t border-dashed border-slate-200 pt-5">

                <div>

                    <dt class="text-sm font-bold text-slate-900">{{ $pagada ? 'Total pagado' : 'Total de la reserva' }}</dt>
                    <p class="mt-1 text-xs text-slate-600">Incluye cargos aplicables</p>

                </div>

                <dd class="ml-auto text-right">
                    <p class="text-2xl font-black tracking-tight text-[#0091FF]">{{ number_format((float) $total['usd'], 2) }} <span class="text-sm">USD</span></p>

                    @if ($total['bs'] !== null)

                        <p class="mt-1 text-xs text-slate-600">Bs. {{ number_format((float) $total['bs'], 2, ',', '.') }}</p>

                    @endif

                </dd>

            </div>

        </dl>

        @if ($cambio !== null)

            <p class="mt-5 rounded-full bg-[#f5f7f9] px-4 py-3 text-xs text-slate-600">
                Cambio de referencia <strong class="font-semibold text-slate-800">{{ number_format((float) $cambio, 2, ',', '.') }} Bs/USD</strong>
            </p>

        @endif

    </div>

</section>

