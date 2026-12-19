{{-- DETALLE DE PAQUETE — Portada, condiciones y selección para una sola salida. --}}
@push('styles')
    @vite('resources/css/programacion-detalle.css')
@endpush
@section('title', ($detalle['nombre'] ?? 'Detalle de la salida').' | Zarpi Travel')

<div class="zarpi-home">

    <main class="home-program-detail">

        <div class="home-container">

            @if ($errorCotizacion)

                <button class="home-button" type="button" wire:click="cargarCotizacion">Volver a cargar la salida</button>

            @elseif ($detalle['habilitar_ventas'] && $mostrarViajeros && auth('web')->check())

                <livewire:programaciones.viajeros
                    :agencia="$agencia"
                    :programacion_id="$detalle['id']"
                />

            @else

                <nav class="program-nav" aria-label="Ruta de navegación">

                    <a href="{{ route('resultados') }}" wire:navigate>← Volver a resultados</a>

                    @if ($detalle['habilitar_ventas'])

                        <a href="#seleccion">Ver selección</a>

                    @endif

                </nav>

                <x-programaciones.galeria-destino :programacion="$detalle" />

                <div class="program-columns">

                    <div>

                        <x-programaciones.pestanas-salida
                            :paquetes="$detalle['paquetes']"
                            :activo="$paqueteId"
                            :$cambio
                        />

                        <x-programaciones.informacion-salida
                            :programacion="$detalle"
                            :paquete="$paquete"
                        />

                        <div id="condiciones-paquete" wire:key="condiciones-{{ $paqueteId }}" role="tabpanel"
                            aria-labelledby="opcion-{{ $paqueteId }}">

                            <x-programaciones.paquete
                                :paquete="$paquete"
                                :programacion="$detalle"
                            />

                        </div>

                    </div>

                    <x-programaciones.resumen
                        :$paquete
                        :$carrito
                        :$totalCentavos
                        :$cambio
                        :$referenciaCambio
                        :$mensajeSeleccion
                        :ventas-web="$detalle['habilitar_ventas']"
                        :cupos-disponibles="$detalle['cupos_disponibles']"
                    />

                </div>

            @endif

        </div>

    </main>

</div>
