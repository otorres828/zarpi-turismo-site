{{--
    Pasajeros de la reserva confirmada: lista editable, contacto y precios recibidos del CRM.
    Componentes utilizados:
    - <livewire:components.pasajeros-lista />: Listado de viajeros y modal con lógica independiente.
    - <x-checkout.resumen-terminales />: Resumen de Terminales.
    - <x-checkout.resumen-pago />: Resumen de pago.
    - <x-checkout.skeleton />: Carga inicial de pasajeros y resumen.
--}}
@section('title', 'Pasajeros')

<main wire:init="cargarResumen" x-data="pasajerosReserva" class="home-container pb-48 pt-8 font-display text-[#091C3B] lg:pb-16">

    @if (! $reserva && ! $errorResumen)
        <x-checkout.skeleton :pasajeros="true" />
    @else
        <div wire:loading.block wire:target="cargarResumen">

            <x-checkout.skeleton :pasajeros="true" />

        </div>
    @endif

    @if ($errorResumen)
        <div wire:loading.remove wire:target="cargarResumen">

            <p role="alert" class="mb-4 text-sm text-red-600">{{ $errorResumen }}</p>
            <button type="button" wire:click="cargarResumen" wire:loading.attr="disabled" class="boton-naranja rounded-xl px-5 py-3 font-bold text-white disabled:opacity-50">Reintentar</button>

        </div>
    @endif

    @if ($reserva)

        <x-layout.volver
            :ruta="route('results', ['origen' => $reserva['terminales']['origen'], 'destino' => $reserva['terminales']['destino'], 'fecha' => $reserva['horarios']['fecha_salida']])"
            name="Volver a resultados de búsqueda"
            accion="vaciarReserva"
            x-on:click="$store.loader.show()"
        />

        <header class="mb-7">
            <h1 class="text-2xl font-extrabold tracking-tight">¿Quiénes van a viajar?</h1>
            @if (isset($reserva['cupos_disponibles']))
                <p role="status" aria-live="polite" class="mt-3 text-sm font-semibold text-[#0091FF] lg:hidden">{{ $reserva['cupos_disponibles'] }} cupos disponibles</p>
            @endif
        </header>

    @endif

        <div wire:loading.remove wire:target="cargarResumen" class="grid items-start gap-6 lg:grid-cols-3">

            <div class="space-y-6 lg:col-span-2">

                @if ($reserva)
                <livewire:components.pasajeros-lista
                    :tarifa-id="$tarifaId"
                    :reserva-id="$reservaId"
                    :pasajeros-reserva="$reserva['pasajeros'] ?? []"
                    :cupos-disponibles="isset($reserva['cupos_disponibles']) ? (int) $reserva['cupos_disponibles'] : null"
                />

                @endif

                @if ($reserva)
                    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">

                        <h2 class="flex items-center gap-2 text-lg font-bold">
                            <span class="material-symbols-outlined text-[#0091FF]" aria-hidden="true">contact_mail</span>
                            Contacto de la reserva
                        </h2>

                        <p class="mt-3 break-words text-sm leading-relaxed text-slate-500">
                            Enviaremos tus pasajes a <span class="font-semibold text-[#091C3B]">{{ $correoUsuario }}</span>
                        </p>

                    </section>
                @endif

            </div>

            @if ($reserva)
            <aside class="min-w-0 space-y-6 lg:sticky lg:top-28">

                <div class="hidden lg:block">

                    <x-checkout.resumen-pago :reserva="$reserva" />

                </div>

                <x-checkout.resumen-terminales
                    :reserva="$reserva"
                    :mostrar-detalles="false"
                />

            </aside>
            @endif

        </div>

    @if ($reserva)
        <x-checkout.continuar-mobile :reserva="$reserva" />
    @endif

</main>

@include('components.checkout.script')
