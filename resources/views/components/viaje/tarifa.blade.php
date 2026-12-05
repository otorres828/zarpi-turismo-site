@props(['cotizacion'])

<aside class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:sticky lg:top-28">

    <h2 class="flex items-center gap-2 text-lg font-bold"><span class="material-symbols-outlined text-xl" aria-hidden="true">receipt_long</span>Resumen de pago</h2>

    <dl class="mt-5 grid grid-cols-[minmax(0,1fr)_max-content_max-content] gap-x-3 gap-y-4 text-sm">

        <x-viaje.importe
            etiqueta="Pasaje"
            :usd="$cotizacion['precios']['monto_pasajes']['usd']"
            :bs="$cotizacion['precios']['monto_pasajes']['bs']"
        />

        <x-viaje.importe
            etiqueta="Tasa de servicio"
            :usd="$cotizacion['precios']['tasa_servicio']['usd']"
            :bs="$cotizacion['precios']['tasa_servicio']['bs']"
        />

        <x-viaje.importe
            etiqueta="Total"
            :usd="$cotizacion['precios']['monto_total']['usd']"
            :bs="$cotizacion['precios']['monto_total']['bs']"
            :total="true"
        />

    </dl>

    <p class="mt-3 text-xs text-slate-500">Tipo de cambio: {{ $cotizacion['tipo_cambio']['valor_usd'] }} Bs por USD</p>

    <p class="mt-5 text-sm font-semibold text-[#0091FF]">{{ $cotizacion['cupos_disponibles'] }} cupos disponibles</p>

    <button type="button" wire:click="continuar" wire:loading.attr="disabled" wire:target="continuar" class="mt-5 w-full rounded-xl boton-naranja px-5 py-3 font-bold text-white disabled:opacity-50">Continuar</button>

    @error('reserva')
        <p class="mt-3 text-sm text-slate-500" role="status">{{ $message }}</p>
    @enderror

    @if ($this->erroresReserva)
        <ul class="mt-2 list-inside list-disc text-sm text-slate-500" role="alert">
            @foreach ($this->erroresReserva as $mensaje)
                <li>{{ $mensaje }}</li>
            @endforeach
        </ul>
    @endif

</aside>
