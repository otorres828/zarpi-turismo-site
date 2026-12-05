@props(['reserva', 'mostrarAcciones' => true, 'continuarHabilitado' => true, 'reportarPago' => false])

<section
    x-data="resumenCompraMovil"
    x-show="!tecladoVisible"
    class="checkout-resumen-mobile fixed inset-x-0 bottom-0 z-40 max-h-[calc(100dvh-24px)] overflow-hidden rounded-t-2xl border-t border-slate-200 bg-white shadow-[0_-8px_30px_rgba(9,28,59,0.1)] lg:hidden"
    style="padding-bottom: env(safe-area-inset-bottom, 0px);"
    aria-label="Resumen de compra"
>

    <button
        type="button"
        x-on:click="abierto = !abierto"
        x-bind:aria-expanded="abierto"
        aria-controls="resumen-compra-mobile"
        class="flex w-full items-center justify-between gap-3 px-5 py-4 text-left"
    >
        <span class="font-bold">Resumen de compra</span>
        <span class="flex items-center gap-3">
            <span class="text-xs tabular-nums text-slate-500" x-text="tiempoExpiracion"></span>
            <span class="material-symbols-outlined text-xl transition-transform" x-bind:class="abierto ? 'rotate-180' : ''" aria-hidden="true">expand_less</span>
        </span>
    </button>

    <div
        id="resumen-compra-mobile"
        x-show="abierto"
        x-cloak
        x-transition.opacity.duration.150ms
        class="max-h-[45dvh] overflow-y-auto border-t border-slate-100 px-5 pb-4"
    >

        <x-checkout.resumen-importes
            :reserva="$reserva"
            :mostrar-total="false"
            :mostrar-cupos="false"
            :mostrar-acciones-cupon="$mostrarAcciones"
        />

        @if ($mostrarAcciones)
            <x-pasajeros.cupon identificador="reserva-cupon-mobile" />
        @endif

    </div>

    <div class="border-t border-slate-100 px-5 pb-4 pt-3">

        <dl class="grid grid-cols-[minmax(0,1fr)_max-content_max-content] items-baseline gap-x-3 text-sm">

            <dt class="font-bold">Total a pagar</dt>
            <dd class="text-right text-lg font-bold tabular-nums text-[#091C3B]">{{ $reserva['precios']['monto_total']['usd'] }} USD</dd>
            <dd class="text-right text-xs tabular-nums text-slate-500">{{ $reserva['precios']['monto_total']['bs'] }} Bs</dd>

        </dl>

        <button
            type="button"
            @if ($reportarPago) x-on:click="$dispatch('reportar-pago')" x-bind:disabled="continuando || expiracionNotificada || esperaPago > 0" @elseif ($continuarHabilitado) x-on:click="continuarCompra()" x-bind:disabled="continuando || expiracionNotificada" @else disabled @endif
            wire:loading.attr="disabled"
            wire:target="continuar"
            class="boton-naranja mt-4 w-full rounded-xl px-6 py-3.5 font-bold text-white disabled:opacity-50"
        >
            Continuar
        </button>

    </div>

</section>
