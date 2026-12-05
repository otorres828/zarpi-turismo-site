@props(['cotizacion'])

<section
    x-data="{ abierto: false }"
    x-show="!$wire.mostrarLogin"
    class="fixed inset-x-0 bottom-0 z-40 overflow-hidden rounded-t-2xl border-t border-slate-200 bg-white shadow-[0_-8px_30px_rgba(9,28,59,0.1)] lg:hidden"
    style="padding-bottom: env(safe-area-inset-bottom, 0px);"
    aria-label="Resumen de pago"
>

    <button type="button" x-on:click="abierto = !abierto" x-bind:aria-expanded="abierto" aria-controls="resumen-viaje-mobile" class="flex w-full items-center justify-between gap-3 px-5 py-4 text-left">
        <span class="font-bold">Resumen de pago</span>
        <span class="material-symbols-outlined text-xl transition-transform" x-bind:class="abierto ? 'rotate-180' : ''" aria-hidden="true">expand_less</span>
    </button>

    <div id="resumen-viaje-mobile" x-show="abierto" x-cloak x-transition.opacity.duration.150ms class="max-h-[40dvh] overflow-y-auto border-t border-slate-100 px-5 pb-4">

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
        </dl>

        <p class="mt-3 text-xs text-slate-500">Tipo de cambio: {{ $cotizacion['tipo_cambio']['valor_usd'] }} Bs por USD</p>

    </div>

    <div class="border-t border-slate-100 px-5 pb-4 pt-3">

        <dl class="grid grid-cols-[minmax(0,1fr)_max-content_max-content] items-baseline gap-x-3 text-sm">
            <dt class="font-bold">Total a pagar</dt>
            <dd class="text-right text-lg font-bold tabular-nums">{{ $cotizacion['precios']['monto_total']['usd'] }} USD</dd>
            <dd class="text-right text-xs tabular-nums text-slate-500">{{ $cotizacion['precios']['monto_total']['bs'] }} Bs</dd>
        </dl>

        <button type="button" wire:click="continuar" wire:loading.attr="disabled" wire:target="continuar" class="boton-naranja mt-4 w-full rounded-xl px-6 py-3.5 font-bold text-white disabled:opacity-50">Continuar</button>

        @error('reserva')
            <p class="mt-3 text-sm text-slate-500" role="alert">{{ $message }}</p>
        @enderror

    </div>

</section>
