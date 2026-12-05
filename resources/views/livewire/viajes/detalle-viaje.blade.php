{{--
    DETALLE Y COTIZACIÓN — Rodando
    Consulta la cotización del CMS para una persona con asiento, sin cupón.

    Componentes utilizados:
    - <x-viaje.encabezado />: Origen y destino.
    - <x-viaje.itinerario />: Fechas y horarios.
    - <x-viaje.mapa />: Coordenadas de los terminales recibidas del CMS.
    - <x-viaje.transporte />: Empresa y comodidades.
    - <x-viaje.tarifa />: Importes cotizados por el CMS.
    - <x-viaje.resumen-mobile />: Resumen desplegable y acción fija en móvil.
    - <x-layout.loader.fullpage />: Indicador de consulta.
--}}

@section('title', 'Detalle del viaje')

@push('styles')
    @vite('resources/js/viaje.js')
@endpush

<main x-data="detalleViaje" class="home-container pb-72 pt-8 font-display text-[#091C3B] lg:pb-8">

    <div wire:loading.remove wire:target="cargarCotizacion">

        @if ($errorCotizacion !== '')
            <section class="rounded-2xl border border-slate-200 bg-white p-6" role="alert">

                <h1 class="mb-3 text-xl font-bold">No pudimos cargar esta salida</h1>
                <p>{{ $errorCotizacion }}</p>

                @if ($erroresCotizacion)
                    <ul class="mt-3 list-inside list-disc text-sm text-slate-500">
                        @foreach ($erroresCotizacion as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <button type="button" wire:click="cargarCotizacion" wire:loading.attr="disabled" class="boton-naranja mt-5 rounded-xl px-5 py-3 font-bold text-white">Reintentar</button>
                <a href="{{ route('home') }}" wire:navigate class="ml-4 text-sm font-semibold text-[#0091FF]">Buscar un nuevo viaje</a>

            </section>

        @elseif ($detalle !== [])

            <x-viaje.encabezado :detalle="$detalle" />

            <div class="grid gap-6 lg:grid-cols-3">

                <div class="space-y-6 lg:col-span-2">

                    <x-viaje.mapa :detalle="$detalle" />

                    <div>

                        <p class="mb-3 text-sm font-semibold text-[#0091FF] lg:hidden" role="status">{{ $cotizacion['cupos_disponibles'] }} cupos disponibles</p>

                        <x-viaje.itinerario :detalle="$detalle" />

                    </div>

                    <x-viaje.transporte :detalle="$detalle" />

                </div>

                <div class="hidden space-y-6 lg:block">

                    <x-viaje.tarifa :cotizacion="$cotizacion" />

                </div>

            </div>

            <x-viaje.resumen-mobile :cotizacion="$cotizacion" />

        @endif

    </div>

    <x-layout.loader.fullpage
        wire:loading.delay
        wire:target="cargarCotizacion,continuar"
    />

    <x-viaje.login-modal :tarifa-id="$tarifaId" />

</main>

@include('components.viaje.script')
