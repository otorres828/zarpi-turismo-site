{{-- Pago de la reserva: cuentas del CRM y resumen sin acciones de cupón.
    Componentes utilizados: x-pago.cuentas, x-checkout.resumen-terminales,
    x-checkout.resumen-pago, x-checkout.resumen-pasajeros, x-checkout.continuar-mobile,
    x-checkout.skeleton.
--}}
@section('title', 'Pago de la reserva')

<main wire:init="cargarPago" x-data="pasajerosReserva" x-on:pago-reportado="clearInterval(intervaloExpiracion); tiempoExpiracion = ''" class="home-container pb-60 pt-6 font-display text-[#091C3B] lg:pb-16">

    <a href="{{ route('checkout.passengers', ['programacion_tramo_id' => $tarifaId, 'reserva_id' => $reservaId]) }}" wire:navigate class="mb-6 inline-flex items-center gap-2 text-sm text-[#0091FF] focus-visible:outline focus-visible:outline-2">
        <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_back</span>Volver a pasajeros
    </a>
    <h1 class="mb-6 text-2xl font-extrabold">Paga tu reserva</h1>

    @if (! $reserva && ! $errorPago)
        <x-checkout.skeleton />
    @else
        <div wire:loading.block wire:target="cargarPago">

            <x-checkout.skeleton />

        </div>
    @endif

    @if ($errorPago)
        <section wire:loading.remove wire:target="cargarPago" class="rounded-2xl border border-slate-200 bg-white p-6">

            <p role="alert" class="mb-4 text-sm text-red-600">{{ $errorPago }}</p>
            @if ($estadoError !== 404)
                <button type="button" wire:click="cargarPago" wire:loading.attr="disabled" class="boton-naranja rounded-xl px-5 py-3 font-bold text-white">Reintentar</button>
            @endif
            <a href="{{ route('results') }}" wire:navigate class="ml-3 text-sm text-[#0091FF]">Volver a buscar</a>

        </section>
    @endif

    @if ($reserva)
        @if ($errorReporte)
            <div role="alert" class="mb-5 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">

                <p>{{ $errorReporte }}</p>
                @foreach (['reserva', 'pasajes', 'cupon', 'pago'] as $campo)
                    @error($campo)<p class="mt-1">{{ $message }}</p>@enderror
                @endforeach
                <p x-show="esperaPago > 0" class="mt-2" x-text="'Podrás reintentar en ' + esperaPago + ' segundos.'"></p>

            </div>
        @endif
        <div wire:loading.remove wire:target="cargarPago" class="grid items-start gap-6 lg:grid-cols-3">

            <section x-show="!expiracionNotificada" aria-label="Datos para pagar" class="min-w-0 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm lg:col-span-2">

                <x-pago.cuentas
                    :cuentas="$reserva['pago']['datos_bancarios']"
                    :monto="$reserva['precios']['monto_total']['bs']"
                />

            </section>

            <aside class="min-w-0 space-y-6 lg:sticky lg:top-24">

                <div class="hidden lg:block">

                    <x-checkout.resumen-pago
                        :reserva="$reserva"
                        :mostrar-acciones="false"
                        :continuar-habilitado="false"
                        :reportar-pago="!empty($reserva['pago']['datos_bancarios'])"
                    />

                </div>

                <x-checkout.resumen-terminales
                    :reserva="$reserva"
                    :mostrar-detalles="false"
                />

                <x-checkout.resumen-pasajeros :pasajeros="$reserva['pasajeros']" />

            </aside>

        </div>
        <x-checkout.continuar-mobile
            :reserva="$reserva"
            :mostrar-acciones="false"
            :continuar-habilitado="false"
            :reportar-pago="!empty($reserva['pago']['datos_bancarios'])"
        />
    @endif

</main>

@include('components.checkout.script')
@include('components.pago.script-copiar')
@include('components.pago.script')
