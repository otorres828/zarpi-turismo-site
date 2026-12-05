{{-- DESTINOS — Tarjetas cuadradas con las portadas reales del catálogo. --}}
@props(['destinos' => [], 'agenciaId' => null])

<section id="destinos" class="home-destinations">

    <div class="home-container">

        <div class="home-section-heading">

            <div>

                <p class="home-eyebrow">{{ $agenciaId ? 'LUGARES QUE DEJAN HUELLA' : 'ELIGE TU PRÓXIMA HISTORIA' }}</p>
                <h2>{{ $agenciaId ? 'Nuestros destinos mejor valorados.' : 'Un país. Mil maneras de vivirlo.' }}</h2>

            </div>

            <a class="home-text-link" href="{{ $agenciaId ? '#proximos-viajes' : '#agencias' }}">{{ $agenciaId ? 'Ver próximas salidas' : 'Conocer las agencias' }} <span aria-hidden="true">↗</span></a>

        </div>

        <div class="home-destination-grid">

            @forelse ($destinos as $destino)
                <a class="home-destination" href="{{ route('agencias.home', ['agencia_id' => $destino['agencia_id'] ?? $agenciaId]) }}#proximos-viajes" wire:navigate x-show="coincide(@js($destino['nombre'].' '.($destino['agencia'] ?? '').' '.($destino['estado'] ?? '')))" aria-label="Descubrir {{ $destino['nombre'] }} con {{ $destino['agencia'] ?? 'esta agencia' }}">
                    @if ($destino['imagen_url'] ?? null)
                        <img src="{{ $destino['imagen_url'] }}" alt="Paisaje de {{ $destino['nombre'] }}" width="800" height="800" loading="lazy">
                    @else
                        <span class="material-symbols-outlined home-image-placeholder" aria-hidden="true">landscape</span>
                    @endif
                    @if (isset($destino['puntuacion']))
                        <span class="home-region">★ {{ number_format((float) $destino['puntuacion'], 1) }} / 5</span>
                    @elseif ($destino['estado'] ?? null)
                        <span class="home-region">{{ $destino['estado'] }}</span>
                    @endif

                    <div class="home-destination-caption">

                        <p>{{ $destino['agencia'] ?? 'Experiencias de nuestra agencia' }}</p>
                        <h3>{{ $destino['nombre'] }}</h3>

                    </div>

                </a>
            @empty
                <p class="home-empty">{{ $agenciaId ? 'Esta agencia todavía no tiene destinos valorados.' : 'Pronto encontrarás nuevos destinos para descubrir.' }}</p>
            @endforelse

        </div>

        @if (!$agenciaId && $destinos)
            <p class="home-photo-credits">Fotos: <a href="https://turismosucre.com.ve/mochima/" target="_blank" rel="noopener noreferrer">TurismoSucre</a> · <a href="https://commons.wikimedia.org/wiki/File:El_Pico_Bol%C3%ADvar.jpg" target="_blank" rel="noopener noreferrer">Nancy Pestana González</a> (<a href="https://creativecommons.org/licenses/by-sa/3.0/" target="_blank" rel="noopener noreferrer">CC BY-SA 3.0</a>).</p>
        @endif

        @if ($destinos)
            <p class="home-empty" x-show="!hayCoincidencias(@js(array_map(function ($destino) { return $destino['nombre'].' '.($destino['agencia'] ?? '').' '.($destino['estado'] ?? ''); }, $destinos)))" x-cloak>No encontramos destinos con ese nombre. Prueba otra búsqueda.</p>
        @endif

    </div>

</section>
