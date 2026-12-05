@props(['reserva', 'mostrarAcciones' => true, 'continuarHabilitado' => true, 'reportarPago' => false])

<section class="h-fit rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
    <div class="flex items-center justify-between gap-3">

        <h2 class="flex items-center gap-2 text-lg font-bold"><span class="material-symbols-outlined text-xl" aria-hidden="true">receipt_long</span>Resumen de pago</h2>

        @if ($reserva['fecha_expiracion'])
            <span
                class="shrink-0 text-xs tabular-nums text-slate-500"
                x-text="tiempoExpiracion"
                title="Expira {{ \Carbon\CarbonImmutable::parse($reserva['fecha_expiracion'])->format('d/m/Y h:i A') }}"
            >
                Expira {{ \Carbon\CarbonImmutable::parse($reserva['fecha_expiracion'])->format('h:i A') }}
            </span>
        @endif

    </div>

    <x-checkout.resumen-importes
        :reserva="$reserva"
        :mostrar-acciones-cupon="$mostrarAcciones"
        :mostrar-cupos="$mostrarAcciones"
    />

    @if ($mostrarAcciones)
        <x-pasajeros.cupon />
    @endif

    <button
        type="button"
        @if ($reportarPago) x-on:click="$dispatch('reportar-pago')" x-bind:disabled="continuando || expiracionNotificada || esperaPago > 0" @elseif ($continuarHabilitado) x-on:click="continuarCompra()" x-bind:disabled="continuando || expiracionNotificada" @else disabled @endif
        wire:loading.attr="disabled"
        wire:target="continuar"
        class="mt-5 hidden w-full rounded-full boton-naranja px-5 py-3.5 font-bold text-white disabled:opacity-50 lg:block"
    >
        Continuar
    </button>
</section>
