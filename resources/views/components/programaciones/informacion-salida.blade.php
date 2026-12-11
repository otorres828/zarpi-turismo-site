{{-- INFO DE LA SALIDA — Presentación e itinerario comunes a todos sus paquetes. --}}
@props(['descripcion', 'itinerario'])

@if (filled($descripcion) || filled($itinerario))
    <div class="program-overview">
        @if (filled($descripcion))
            <section class="program-description" aria-labelledby="descripcion-salida-titulo">
                <h2 id="descripcion-salida-titulo">Sobre esta salida</h2>
                <p>{{ $descripcion }}</p>
            </section>
        @endif

        @if (filled($itinerario))
            <div class="package-notes">
                <x-programaciones.seccion-acordeon titulo="Itinerario" icono="route">
                    <p>{{ $itinerario }}</p>
                </x-programaciones.seccion-acordeon>
            </div>
        @endif
    </div>
@endif
