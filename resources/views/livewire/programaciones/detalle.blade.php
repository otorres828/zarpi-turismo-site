{{-- DETALLE DE PAQUETE — Portada, condiciones y selección para una sola salida. --}}
@push('styles')
    @vite('resources/css/programacion-detalle.css')
@endpush
@section('title', $programacion['nombre'].' · '.$paquete['nombre'].' | Zarpi Travel')

<div class="zarpi-home">
    <x-home.header />
    <main class="home-program-detail">
        <div class="home-container">
            <nav class="program-nav" aria-label="Ruta de navegación">
                <a href="{{ route('resultados') }}" wire:navigate>← Volver a los paquetes</a>
                <a href="#seleccion">Ver selección</a>
            </nav>

            <x-programaciones.encabezado :programacion="$programacion" :paquete="$paquete" />
            <div class="program-columns">
                <div>
                    <p class="package-departure"><span class="material-symbols-outlined" aria-hidden="true">calendar_month</span> Salida · {{ $programacion['fecha'] }}</p>
                    <x-programaciones.paquete :paquete="$paquete" :programacion="$programacion" />
                </div>
                <x-programaciones.resumen :slug="$slug" :paquete="$paquete" :carrito="$carrito" :total-centavos="$totalCentavos" />
            </div>

            @if ($alternativas)
                <section class="program-related" aria-labelledby="otros-paquetes">
                    <h2 id="otros-paquetes">Otros paquetes de esta salida</h2>
                    <div>
                        @foreach ($alternativas as $oferta)
                            <x-programaciones.tarjeta :programacion="$oferta" />
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </main>
    <x-home.footer />
</div>
