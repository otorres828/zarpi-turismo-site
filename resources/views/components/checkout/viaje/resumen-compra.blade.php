@props(['reserva'])

@php
    $cantidadPasajes = $reserva['cantidad_pasajeros']
        ?? count($reserva['pasajeros'] ?? []);

    $cantidadConAsiento = collect($reserva['pasajeros'] ?? [])
        ->whereNotNull('numero_asiento')
        ->count();

    $descuentoUsd = (float) $reserva['precios']['descuento_aplicado']['usd'];
    $tasaUsd = (float) $reserva['precios']['tasa_servicio']['usd'];
@endphp

<section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

    <div class="border-b border-slate-100 px-5 py-5 sm:px-6">

        <h2 class="text-lg font-bold text-slate-950">
            Resumen de compra
        </h2>

        <p class="mt-1 text-xs text-slate-500">
            Detalle del importe pagado
        </p>

    </div>

    <div class="p-5 sm:p-6">

        <dl class="space-y-4">

            <div class="flex items-start justify-between gap-4">

                <div>

                    <dt class="text-sm font-medium text-slate-600">
                        Pasajes
                    </dt>

                    <dd class="mt-0.5 text-xs text-slate-400">
                        {{ $cantidadPasajes }}
                        {{ $cantidadPasajes === 1 ? 'pasajero' : 'pasajeros' }}

                        @if ($cantidadConAsiento)
                            · {{ $cantidadConAsiento }} con asiento
                        @endif
                    </dd>

                </div>

                <div class="text-right">

                    <p class="text-sm font-bold text-slate-900">
                        {{ number_format($reserva['precios']['monto_pasajes']['usd'], 2) }} USD
                    </p>

                    <p class="mt-0.5 text-xs text-slate-400">
                        {{ number_format($reserva['precios']['monto_pasajes']['bs'], 2, ',', '.') }} Bs
                    </p>

                </div>

            </div>

            @if ($descuentoUsd > 0)

                <div class="flex items-start justify-between gap-4">

                    <div>

                        <dt class="flex items-center gap-2 text-sm font-medium text-emerald-600">
                            Descuento

                            @if (($reserva['cupon'] ?? null) !== null)
                                <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold uppercase text-emerald-600">
                                    {{ $reserva['cupon']['codigo'] }}
                                </span>
                            @endif
                        </dt>

                    </div>

                    <div class="text-right">

                        <p class="text-sm font-bold text-emerald-600">
                            -{{ number_format($reserva['precios']['descuento_aplicado']['usd'], 2) }} USD
                        </p>

                        <p class="mt-0.5 text-xs text-slate-400">
                            {{ number_format($reserva['precios']['descuento_aplicado']['bs'], 2, ',', '.') }} Bs
                        </p>

                    </div>

                </div>

            @endif

            @if ($tasaUsd > 0)

                <div class="flex items-start justify-between gap-4">

                    <dt class="text-sm font-medium text-slate-600">
                        Tasa de servicio
                    </dt>

                    <div class="text-right">

                        <p class="text-sm font-bold text-slate-900">
                            {{ number_format($reserva['precios']['tasa_servicio']['usd'], 2) }} USD
                        </p>

                        <p class="mt-0.5 text-xs text-slate-400">
                            {{ number_format($reserva['precios']['tasa_servicio']['bs'], 2, ',', '.') }} Bs
                        </p>

                    </div>

                </div>

            @endif

        </dl>

        <div class="my-6 border-t border-dashed border-slate-200"></div>

        <div class="flex items-end justify-between gap-4">

            <div>

                <p class="text-sm font-bold text-slate-900">
                    Total pagado
                </p>

                <p class="mt-1 text-xs text-slate-400">
                    Incluye cargos aplicables
                </p>

            </div>

            <div class="text-right">

                <p class="text-2xl font-black tracking-tight text-[#0091FF]">
                    {{ number_format($reserva['precios']['monto_total']['usd'], 2) }}
                    <span class="text-sm">USD</span>
                </p>

                <p class="mt-1 text-xs font-medium text-slate-500">
                    {{ number_format($reserva['precios']['monto_total']['bs'], 2, ',', '.') }} Bs
                </p>

            </div>

        </div>

        @if (isset($reserva['tipo_cambio']['valor_usd']))

            <div class="mt-5 rounded-xl bg-slate-50 px-4 py-3">

                <p class="text-xs text-slate-500">
                    Tipo de cambio
                    <span class="font-semibold text-slate-700">
                        {{ $reserva['tipo_cambio']['valor_usd'] }} Bs/USD
                    </span>
                </p>

            </div>

        @endif

    </div>

</section>