{{-- DETALLE DE PAQUETE — Portada, condiciones y selección para una sola salida. --}}
@push('styles')
    @vite('resources/css/programacion-detalle.css')
@endpush
@section('title', $programacion['nombre'] . ($vistaGeneral ? '' : ' · ' . $paquete['nombre']) . ' | Zarpi Travel')

<div class="zarpi-home">
    <x-home.header />
    <main class="home-program-detail">
        <div class="home-container">
            <nav class="program-nav" aria-label="Ruta de navegación">
                <a href="{{ route('resultados') }}" wire:navigate>← Volver a resultados</a>
                <a href="#seleccion">Ver selección</a>
            </nav>

            <x-programaciones.galeria-destino :programacion="$programacion" />

            <div class="program-columns">
                <div>

                    <x-programaciones.pestanas-salida :paquetes="$programacion['paquetes']" :activo="$paqueteId" />

                    <div id="condiciones-paquete" wire:key="condiciones-{{ $paqueteId }}" role="tabpanel"
                        aria-labelledby="opcion-{{ $paqueteId }}">
                        <x-programaciones.paquete :paquete="$paquete" :programacion="$programacion" />

                    </div>

                </div>
                <x-programaciones.resumen :agencia="$agencia" :programacion-id="$programacion['id']" :paquete="$paquete" :carrito="$carrito"
                    :total-centavos="$totalCentavos" />
            </div>

        </div>
    </main>
    <x-home.footer />
</div>
