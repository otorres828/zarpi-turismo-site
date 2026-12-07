{{-- DETALLE DE PAQUETE — Portada, condiciones y selección para una sola salida. --}}
@push('styles')
    @vite('resources/css/programacion-detalle.css')
@endpush
@section('title', $programacion['nombre'].($vistaGeneral ? '' : ' · '.$paquete['nombre']).' | Zarpi Travel')

<div class="zarpi-home">
    <x-home.header />
    <main class="home-program-detail">
        <div class="home-container">
            <nav class="program-nav" aria-label="Ruta de navegación">
                <a href="{{ route('resultados') }}" wire:navigate>← Volver a resultados</a>
                <a href="#seleccion">Ver selección</a>
            </nav>

            @if ($vistaGeneral)
                <x-programaciones.galeria-destino :programacion="$programacion" />
            @else
                <x-programaciones.encabezado :programacion="$programacion" :paquete="$paquete" />
            @endif
            <div class="program-columns">
                <div>
                    @unless ($vistaGeneral)
                        <p class="package-departure"><span class="material-symbols-outlined" aria-hidden="true">calendar_month</span> Salida · {{ $programacion['fecha'] }}</p>
                    @endunless
                    @if ($vistaGeneral)
                        <x-programaciones.pestanas-salida :paquetes="$programacion['paquetes']" :activo="$paqueteId" />
                        <div id="condiciones-paquete" wire:key="condiciones-{{ $paqueteId }}" role="tabpanel" aria-labelledby="opcion-{{ $paqueteId }}">
                            <x-programaciones.paquete :paquete="$paquete" :programacion="$programacion" />
                            <a class="package-detail-link" href="{{ route('programaciones.paquete', ['agencia' => $agencia, 'programacion_id' => $programacion['slug'] ?? $programacion['id'], 'paquete' => $paqueteId]) }}" wire:navigate>Ver detalle del paquete {{ $paquete['nombre'] }} →</a>
                        </div>
                    @else
                        <x-programaciones.paquete :paquete="$paquete" :programacion="$programacion" />
                        <a class="package-detail-link" href="{{ route('programaciones.show', ['agencia' => $agencia, 'programacion_id' => $programacion['slug'] ?? $programacion['id'], 'opcion' => $paqueteId]) }}" wire:navigate>Comparar paquetes de esta salida →</a>
                    @endif
                </div>
                <x-programaciones.resumen :agencia="$agencia" :programacion-id="$programacion['id']" :paquete="$paquete" :carrito="$carrito" :total-centavos="$totalCentavos" />
            </div>

            @if (! $vistaGeneral && $alternativas)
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
